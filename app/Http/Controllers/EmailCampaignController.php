<?php

namespace App\Http\Controllers;

use App\Mail\CampaignEmailMailable;
use App\Models\CampaignRecipient;
use App\Models\Contact;
use App\Models\EmailCampaign;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Services\CampaignDispatcher;
use App\Services\RecipientResolver;
use App\Services\TemplateRenderer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class EmailCampaignController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('search', ''));

        $campaigns = EmailCampaign::with(['template', 'creator'])
            ->where('company_id', $companyId)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$search}%")
                ->orWhere('subject', 'like', "%{$search}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('campaigns.index', compact('campaigns', 'status', 'search'));
    }

    public function create(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $company = $request->user()->company;

        return view('campaigns.create', [
            'templates' => EmailTemplate::where('company_id', $companyId)->where('is_archived', false)->orderBy('name')->get(),
            'contacts' => Contact::where('company_id', $companyId)->orderBy('name')->get(),
            'leads' => Lead::where('company_id', $companyId)->orderBy('name')->get(),
            'company' => $company,
            'timezones' => $this->commonTimezones(),
            'variables' => TemplateRenderer::AVAILABLE_VARIABLES,
        ]);
    }

    public function store(
        Request $request,
        RecipientResolver $resolver,
        CampaignDispatcher $dispatcher
    ): RedirectResponse {
        $user = $request->user();
        $company = $user->company;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_email' => ['required', 'email', 'max:150'],
            'email_template_id' => ['nullable', 'exists:email_templates,id'],
            'html_content' => ['required', 'string'],
            'contact_ids' => ['nullable', 'array'],
            'contact_ids.*' => ['integer'],
            'lead_ids' => ['nullable', 'array'],
            'lead_ids.*' => ['integer'],
            'csv_file' => ['nullable', 'file', 'mimes:csv,txt', 'max:4096'],
            'manual_emails' => ['nullable', 'string'],
            'action' => ['required', 'in:draft,send_now,schedule'],
            'schedule_date' => ['required_if:action,schedule', 'nullable', 'date'],
            'schedule_time' => ['required_if:action,schedule', 'nullable', 'date_format:H:i'],
            'timezone' => ['required_if:action,schedule', 'nullable', 'timezone'],
        ]);

        if (! empty($data['email_template_id'])) {
            $tpl = EmailTemplate::find($data['email_template_id']);
            abort_unless($tpl && $tpl->company_id === $user->company_id, 403);
        }

        $resolved = $resolver->resolve(
            companyId: $user->company_id,
            contactIds: $data['contact_ids'] ?? [],
            leadIds: $data['lead_ids'] ?? [],
            csvFile: $request->file('csv_file'),
            manualEmails: $data['manual_emails'] ?? null,
            defaultCompanyName: $company?->name,
        );

        if (in_array($data['action'], ['send_now', 'schedule'], true) && count($resolved['valid']) === 0) {
            return back()
                ->withInput()
                ->withErrors(['recipients' => 'Please provide at least one valid, non-suppressed recipient before sending or scheduling.']);
        }

        $scheduledAtUtc = null;
        $timezone = null;
        if ($data['action'] === 'schedule') {
            $timezone = $data['timezone'];
            $scheduledAtUtc = Carbon::createFromFormat(
                'Y-m-d H:i',
                $data['schedule_date'] . ' ' . $data['schedule_time'],
                $timezone
            )->setTimezone('UTC');

            if ($scheduledAtUtc->isPast()) {
                return back()
                    ->withInput()
                    ->withErrors(['schedule_date' => 'Scheduled date and time must be in the future.']);
            }
        }

        $campaign = EmailCampaign::create([
            'company_id' => $user->company_id,
            'email_template_id' => $data['email_template_id'] ?? null,
            'name' => $data['name'],
            'subject' => $data['subject'],
            'sender_name' => $data['sender_name'],
            'sender_email' => $data['sender_email'],
            'html_content' => $data['html_content'],
            'status' => $data['action'] === 'schedule' ? EmailCampaign::STATUS_SCHEDULED : EmailCampaign::STATUS_DRAFT,
            'scheduled_at' => $scheduledAtUtc,
            'timezone' => $timezone,
            'created_by' => $user->id,
        ]);

        $resolver->syncCampaignRecipients($campaign, $resolved);

        $invalidNotice = count($resolved['invalid']) > 0
            ? ' (' . count($resolved['invalid']) . ' invalid email(s) skipped)'
            : '';

        if ($data['action'] === 'send_now') {
            abort_unless($user->hasPermission('campaigns.send'), 403);
            $dispatched = $dispatcher->dispatch($campaign);

            return redirect()
                ->route('reports.show', $campaign)
                ->with('success', "Campaign queued for bulk sending to {$dispatched} recipient(s).{$invalidNotice}");
        }

        if ($data['action'] === 'schedule') {
            abort_unless($user->hasPermission('campaigns.schedule'), 403);
            return redirect()
                ->route('scheduled.index')
                ->with('success', "Campaign scheduled for {$data['schedule_date']} {$data['schedule_time']} ({$timezone}).{$invalidNotice}");
        }

        return redirect()
            ->route('campaigns.preview', $campaign)
            ->with('success', "Campaign saved as draft.{$invalidNotice}");
    }

    public function edit(Request $request, EmailCampaign $campaign): View
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);
        abort_unless($campaign->isEditable(), 403, 'Only draft or scheduled campaigns can be edited.');

        $companyId = $request->user()->company_id;
        $selectedContactIds = $campaign->recipients()->where('source_type', 'contact')->pluck('source_id')->filter()->all();
        $selectedLeadIds = $campaign->recipients()->where('source_type', 'lead')->pluck('source_id')->filter()->all();
        $manualEmails = $campaign->recipients()
            ->whereIn('source_type', ['manual', 'csv'])
            ->pluck('email')
            ->implode("\n");

        return view('campaigns.edit', [
            'campaign' => $campaign,
            'templates' => EmailTemplate::where('company_id', $companyId)->where('is_archived', false)->orderBy('name')->get(),
            'contacts' => Contact::where('company_id', $companyId)->orderBy('name')->get(),
            'leads' => Lead::where('company_id', $companyId)->orderBy('name')->get(),
            'selectedContactIds' => $selectedContactIds,
            'selectedLeadIds' => $selectedLeadIds,
            'manualEmails' => $manualEmails,
            'timezones' => $this->commonTimezones(),
            'variables' => TemplateRenderer::AVAILABLE_VARIABLES,
        ]);
    }

    public function update(
        Request $request,
        EmailCampaign $campaign,
        RecipientResolver $resolver,
        CampaignDispatcher $dispatcher
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($campaign->company_id === $user->company_id, 403);
        abort_unless($campaign->isEditable(), 403, 'Only draft or scheduled campaigns can be edited.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_email' => ['required', 'email', 'max:150'],
            'email_template_id' => ['nullable', 'exists:email_templates,id'],
            'html_content' => ['required', 'string'],
            'contact_ids' => ['nullable', 'array'],
            'contact_ids.*' => ['integer'],
            'lead_ids' => ['nullable', 'array'],
            'lead_ids.*' => ['integer'],
            'csv_file' => ['nullable', 'file', 'mimes:csv,txt', 'max:4096'],
            'manual_emails' => ['nullable', 'string'],
            'action' => ['required', 'in:draft,send_now,schedule'],
            'schedule_date' => ['required_if:action,schedule', 'nullable', 'date'],
            'schedule_time' => ['required_if:action,schedule', 'nullable', 'date_format:H:i'],
            'timezone' => ['required_if:action,schedule', 'nullable', 'timezone'],
        ]);

        $resolved = $resolver->resolve(
            companyId: $user->company_id,
            contactIds: $data['contact_ids'] ?? [],
            leadIds: $data['lead_ids'] ?? [],
            csvFile: $request->file('csv_file'),
            manualEmails: $data['manual_emails'] ?? null,
            defaultCompanyName: $user->company?->name,
        );

        if (in_array($data['action'], ['send_now', 'schedule'], true) && count($resolved['valid']) === 0) {
            return back()
                ->withInput()
                ->withErrors(['recipients' => 'Please provide at least one valid, non-suppressed recipient.']);
        }

        $scheduledAtUtc = null;
        $timezone = null;
        if ($data['action'] === 'schedule') {
            $timezone = $data['timezone'];
            $scheduledAtUtc = Carbon::createFromFormat(
                'Y-m-d H:i',
                $data['schedule_date'] . ' ' . $data['schedule_time'],
                $timezone
            )->setTimezone('UTC');

            if ($scheduledAtUtc->isPast()) {
                return back()
                    ->withInput()
                    ->withErrors(['schedule_date' => 'Scheduled date and time must be in the future.']);
            }
        }

        $campaign->update([
            'email_template_id' => $data['email_template_id'] ?? null,
            'name' => $data['name'],
            'subject' => $data['subject'],
            'sender_name' => $data['sender_name'],
            'sender_email' => $data['sender_email'],
            'html_content' => $data['html_content'],
            'status' => $data['action'] === 'schedule' ? EmailCampaign::STATUS_SCHEDULED : EmailCampaign::STATUS_DRAFT,
            'scheduled_at' => $scheduledAtUtc,
            'timezone' => $timezone,
        ]);

        $resolver->syncCampaignRecipients($campaign, $resolved);

        if ($data['action'] === 'send_now') {
            abort_unless($user->hasPermission('campaigns.send'), 403);
            $dispatched = $dispatcher->dispatch($campaign);

            return redirect()
                ->route('reports.show', $campaign)
                ->with('success', "Campaign queued for bulk sending to {$dispatched} recipient(s).");
        }

        if ($data['action'] === 'schedule') {
            abort_unless($user->hasPermission('campaigns.schedule'), 403);
            return redirect()
                ->route('scheduled.index')
                ->with('success', "Campaign scheduled for {$data['schedule_date']} {$data['schedule_time']} ({$timezone}).");
        }

        return redirect()
            ->route('campaigns.preview', $campaign)
            ->with('success', 'Campaign updated.');
    }

    public function preview(Request $request, EmailCampaign $campaign, TemplateRenderer $renderer): View
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        $firstRecipient = $campaign->recipients()->where('status', '!=', CampaignRecipient::STATUS_EXCLUDED)->first();
        $variables = $firstRecipient ? [
            'contact_name' => $firstRecipient->name ?: 'Valued Contact',
            'contact_email' => $firstRecipient->email,
            'company_name' => $firstRecipient->company_name ?: ($request->user()->company?->name ?? 'Your Company'),
        ] : $renderer->sampleVariables($request->user()->company?->name);

        $renderedSubject = $renderer->render($campaign->subject, $variables);
        $renderedHtml = $renderer->render($campaign->html_content, $variables);

        return view('campaigns.preview', compact('campaign', 'renderedSubject', 'renderedHtml', 'variables'));
    }

    public function sendTest(Request $request, EmailCampaign $campaign, TemplateRenderer $renderer): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        $data = $request->validate([
            'test_email' => ['required', 'email', 'max:150'],
        ]);

        $variables = [
            'contact_name' => $request->user()->name,
            'contact_email' => $data['test_email'],
            'company_name' => $request->user()->company?->name ?? 'Acme CRM Corp',
        ];

        Mail::to($data['test_email'])->send(new CampaignEmailMailable(
            emailSubject: '[TEST] ' . $renderer->render($campaign->subject, $variables),
            htmlBody: $renderer->render($campaign->html_content, $variables),
            senderName: $campaign->sender_name,
            senderEmail: $campaign->sender_email,
        ));

        return back()->with('success', "Test email sent to {$data['test_email']}.");
    }

    public function sendNow(Request $request, EmailCampaign $campaign, CampaignDispatcher $dispatcher): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        if (! $campaign->isEditable()) {
            return back()->with('error', 'This campaign cannot be started in its current state.');
        }

        $pendingCount = $campaign->recipients()->where('status', CampaignRecipient::STATUS_PENDING)->count();
        if ($pendingCount === 0) {
            return back()->with('error', 'No valid pending recipients found for this campaign.');
        }

        $dispatched = $dispatcher->dispatch($campaign);

        return redirect()
            ->route('reports.show', $campaign)
            ->with('success', "Queued {$dispatched} emails for background delivery.");
    }

    public function pause(Request $request, EmailCampaign $campaign): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        if ($campaign->canBePaused()) {
            $campaign->update(['status' => EmailCampaign::STATUS_PAUSED]);
            return back()->with('success', 'Campaign paused. Pending queued sends will be held.');
        }

        return back()->with('error', 'Campaign cannot be paused in its current state.');
    }

    public function resume(Request $request, EmailCampaign $campaign, CampaignDispatcher $dispatcher): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        if ($campaign->status !== EmailCampaign::STATUS_PAUSED) {
            return back()->with('error', 'Only paused campaigns can be resumed.');
        }

        $campaign->recipients()
            ->where('status', CampaignRecipient::STATUS_QUEUED)
            ->update(['status' => CampaignRecipient::STATUS_PENDING]);

        $count = $dispatcher->dispatch($campaign);

        return back()->with('success', "Campaign resumed and {$count} pending recipient(s) re-queued.");
    }

    public function cancel(Request $request, EmailCampaign $campaign): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        if (! $campaign->canBeCancelled()) {
            return back()->with('error', 'Campaign cannot be cancelled in its current state.');
        }

        $campaign->recipients()
            ->whereIn('status', [CampaignRecipient::STATUS_PENDING, CampaignRecipient::STATUS_QUEUED])
            ->update(['status' => CampaignRecipient::STATUS_CANCELLED]);

        $campaign->update(['status' => EmailCampaign::STATUS_CANCELLED]);
        $campaign->refreshCounts();

        return back()->with('success', 'Campaign cancelled and pending sends stopped.');
    }

    public function retryFailed(Request $request, EmailCampaign $campaign, CampaignDispatcher $dispatcher): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        $count = $dispatcher->retryFailed($campaign);
        if ($count === 0) {
            return back()->with('info', 'There are no failed recipients to retry.');
        }

        return back()->with('success', "Re-queued {$count} failed recipient(s) for delivery.");
    }

    private function commonTimezones(): array
    {
        return [
            'UTC',
            'Asia/Kolkata',
            'America/New_York',
            'America/Chicago',
            'America/Denver',
            'America/Los_Angeles',
            'Europe/London',
            'Europe/Paris',
            'Europe/Berlin',
            'Asia/Dubai',
            'Asia/Singapore',
            'Asia/Tokyo',
            'Australia/Sydney',
        ];
    }
}
