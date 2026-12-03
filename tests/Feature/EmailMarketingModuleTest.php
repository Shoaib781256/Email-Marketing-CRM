<?php

namespace Tests\Feature;

use App\Jobs\SendCampaignEmailJob;
use App\Mail\CampaignEmailMailable;
use App\Models\CampaignRecipient;
use App\Models\Company;
use App\Models\Contact;
use App\Models\EmailCampaign;
use App\Models\EmailSuppression;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\User;
use App\Services\TemplateRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class EmailMarketingModuleTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private User $admin;
    private User $viewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name' => 'Acme Test Corp',
            'default_sender_name' => 'Acme Team',
            'default_sender_email' => 'noreply@acme.test',
        ]);

        $this->admin = User::create([
            'company_id' => $this->company->id,
            'name' => 'Admin User',
            'email' => 'admin@acme.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'permissions' => ['templates.manage', 'campaigns.manage', 'campaigns.send', 'campaigns.schedule', 'reports.view', 'contacts.manage'],
            'is_active' => true,
        ]);

        $this->viewer = User::create([
            'company_id' => $this->company->id,
            'name' => 'Viewer User',
            'email' => 'viewer@acme.test',
            'password' => bcrypt('password'),
            'role' => 'viewer',
            'permissions' => ['reports.view'],
            'is_active' => true,
        ]);
    }

    public function test_permissions_restrict_viewer_from_creating_templates_or_campaigns(): void
    {
        $this->actingAs($this->viewer)
            ->get(route('templates.index'))
            ->assertStatus(403);

        $this->actingAs($this->viewer)
            ->get(route('reports.index'))
            ->assertOk();
    }

    public function test_template_crud_preview_and_test_email(): void
    {
        Mail::fake();

        $this->actingAs($this->admin)
            ->post(route('templates.store'), [
                'name' => 'Welcome Template',
                'category' => 'Onboarding',
                'subject' => 'Hello {{contact_name}} from {{company_name}}',
                'html_content' => '<p>Hi {{contact_name}} ({{contact_email}}) at {{company_name}}</p>',
            ])
            ->assertRedirect();

        $template = EmailTemplate::firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('templates.preview', $template))
            ->assertOk()
            ->assertSee('Hello Sarah Connor from Acme Test Corp')
            ->assertSee('sarah.connor@example.com');

        $this->actingAs($this->admin)
            ->post(route('templates.send-test', $template), [
                'test_email' => 'qa@acme.test',
            ])
            ->assertRedirect();

        Mail::assertSent(CampaignEmailMailable::class, function (CampaignEmailMailable $mail) {
            return $mail->hasTo('qa@acme.test') && str_contains($mail->emailSubject, '[TEST]');
        });
    }

    public function test_campaign_resolves_recipients_deduplicates_excludes_suppressed_and_queues_jobs(): void
    {
        Queue::fake();

        $validContact = Contact::create([
            'company_id' => $this->company->id,
            'name' => 'Valid Contact',
            'email' => 'valid@example.com',
            'company_name' => 'Client Co',
        ]);

        $unsubscribedContact = Contact::create([
            'company_id' => $this->company->id,
            'name' => 'Opted Out',
            'email' => 'optedout@example.com',
            'is_unsubscribed' => true,
        ]);

        $lead = Lead::create([
            'company_id' => $this->company->id,
            'name' => 'Qualified Lead',
            'email' => 'lead@example.com',
            'company_name' => 'Lead Corp',
        ]);

        EmailSuppression::create([
            'company_id' => $this->company->id,
            'email' => 'blocked@example.com',
            'reason' => 'bounced',
        ]);

        $csv = UploadedFile::fake()->createWithContent(
            'recipients.csv',
            "name,email,company_name\nCSV User,csv@example.com,CSV Inc\nDuplicate Contact,valid@example.com,Client Co\nBlocked User,blocked@example.com,Bad Co\n"
        );

        $response = $this->actingAs($this->admin)->post(route('campaigns.store'), [
            'name' => 'Launch Campaign',
            'subject' => 'Hi {{contact_name}}',
            'sender_name' => 'Acme Team',
            'sender_email' => 'noreply@acme.test',
            'html_content' => '<p>Welcome {{contact_name}} at {{company_name}}</p>',
            'contact_ids' => [$validContact->id, $unsubscribedContact->id],
            'lead_ids' => [$lead->id],
            'csv_file' => $csv,
            'manual_emails' => "manual@example.com, invalid-email-address",
            'action' => 'send_now',
        ]);

        $response->assertRedirect();

        $campaign = EmailCampaign::firstOrFail();
        $this->assertSame(4, $campaign->total_recipients); // valid@example.com, lead@example.com, csv@example.com, manual@example.com
        $this->assertSame(2, $campaign->excluded_recipients); // optedout@example.com, blocked@example.com
        $this->assertSame(EmailCampaign::STATUS_QUEUED, $campaign->status);

        Queue::assertPushed(SendCampaignEmailJob::class, 4);
    }

    public function test_send_campaign_email_job_sends_once_and_updates_campaign_progress(): void
    {
        Mail::fake();

        $campaign = EmailCampaign::create([
            'company_id' => $this->company->id,
            'name' => 'Job Test Campaign',
            'subject' => 'Hello {{contact_name}}',
            'sender_name' => 'Acme Team',
            'sender_email' => 'noreply@acme.test',
            'html_content' => '<p>Hi {{contact_name}} ({{contact_email}}) - {{company_name}}</p>',
            'status' => EmailCampaign::STATUS_QUEUED,
            'total_recipients' => 1,
        ]);

        $recipient = CampaignRecipient::create([
            'campaign_id' => $campaign->id,
            'email' => 'john@example.com',
            'name' => 'John Doe',
            'company_name' => 'Doe LLC',
            'source_type' => 'manual',
            'status' => CampaignRecipient::STATUS_QUEUED,
        ]);

        $job = new SendCampaignEmailJob($recipient->id);
        $job->handle(app(TemplateRenderer::class));

        // Calling handle again must not send duplicate email
        $job->handle(app(TemplateRenderer::class));

        Mail::assertSent(CampaignEmailMailable::class, 1);

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame(CampaignRecipient::STATUS_DELIVERED, $recipient->status);
        $this->assertSame(1, $campaign->delivered_count);
        $this->assertSame(EmailCampaign::STATUS_COMPLETED, $campaign->status);
    }

    public function test_scheduler_command_dispatches_only_due_scheduled_campaigns(): void
    {
        Queue::fake();

        $dueCampaign = EmailCampaign::create([
            'company_id' => $this->company->id,
            'name' => 'Due Campaign',
            'subject' => 'Due',
            'sender_name' => 'Acme',
            'sender_email' => 'noreply@acme.test',
            'html_content' => '<p>Due</p>',
            'status' => EmailCampaign::STATUS_SCHEDULED,
            'scheduled_at' => now('UTC')->subMinute(),
            'timezone' => 'UTC',
            'total_recipients' => 1,
        ]);

        CampaignRecipient::create([
            'campaign_id' => $dueCampaign->id,
            'email' => 'due@example.com',
            'status' => CampaignRecipient::STATUS_PENDING,
        ]);

        $futureCampaign = EmailCampaign::create([
            'company_id' => $this->company->id,
            'name' => 'Future Campaign',
            'subject' => 'Future',
            'sender_name' => 'Acme',
            'sender_email' => 'noreply@acme.test',
            'html_content' => '<p>Future</p>',
            'status' => EmailCampaign::STATUS_SCHEDULED,
            'scheduled_at' => now('UTC')->addHour(),
            'timezone' => 'UTC',
            'total_recipients' => 1,
        ]);

        CampaignRecipient::create([
            'campaign_id' => $futureCampaign->id,
            'email' => 'future@example.com',
            'status' => CampaignRecipient::STATUS_PENDING,
        ]);

        $this->artisan('campaigns:process-scheduled')->assertExitCode(0);

        Queue::assertPushed(SendCampaignEmailJob::class, 1);
        $this->assertSame(EmailCampaign::STATUS_QUEUED, $dueCampaign->fresh()->status);
        $this->assertSame(EmailCampaign::STATUS_SCHEDULED, $futureCampaign->fresh()->status);
    }
}
