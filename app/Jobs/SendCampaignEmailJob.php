<?php

namespace App\Jobs;

use App\Mail\CampaignEmailMailable;
use App\Models\CampaignRecipient;
use App\Models\EmailCampaign;
use App\Services\TemplateRenderer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SendCampaignEmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function __construct(
        public int $campaignRecipientId
    ) {}

    public function handle(TemplateRenderer $renderer): void
    {
        $recipient = CampaignRecipient::with('campaign.company')->find($this->campaignRecipientId);
        if (! $recipient || ! $recipient->campaign) {
            return;
        }

        $campaign = $recipient->campaign;

        // Respect pause/cancel controls before sending
        if ($campaign->status === EmailCampaign::STATUS_CANCELLED) {
            if (in_array($recipient->status, [CampaignRecipient::STATUS_PENDING, CampaignRecipient::STATUS_QUEUED], true)) {
                $recipient->update(['status' => CampaignRecipient::STATUS_CANCELLED]);
                $campaign->refreshCounts();
            }
            return;
        }

        if ($campaign->status === EmailCampaign::STATUS_PAUSED) {
            if ($recipient->status === CampaignRecipient::STATUS_QUEUED) {
                $recipient->update(['status' => CampaignRecipient::STATUS_PENDING]);
                $campaign->refreshCounts();
            }
            return;
        }

        // Prevent duplicate email sending
        if (in_array($recipient->status, [
            CampaignRecipient::STATUS_SENT,
            CampaignRecipient::STATUS_DELIVERED,
            CampaignRecipient::STATUS_CANCELLED,
            CampaignRecipient::STATUS_EXCLUDED,
        ], true)) {
            return;
        }

        if ($campaign->status === EmailCampaign::STATUS_QUEUED) {
            $campaign->update([
                'status' => EmailCampaign::STATUS_SENDING,
                'sending_started_at' => $campaign->sending_started_at ?? now(),
            ]);
        }

        $recipient->update([
            'status' => CampaignRecipient::STATUS_PROCESSING,
            'attempts' => $recipient->attempts + 1,
            'error_message' => null,
        ]);

        $variables = [
            'contact_name' => $recipient->name ?: 'Valued Contact',
            'contact_email' => $recipient->email,
            'company_name' => $recipient->company_name ?: ($campaign->company?->name ?? 'Your Company'),
        ];

        $renderedSubject = $renderer->render($campaign->subject, $variables);
        $renderedHtml = $renderer->render($campaign->html_content, $variables);

        try {
            $sentMessage = Mail::to($recipient->email, $recipient->name)
                ->send(new CampaignEmailMailable(
                    emailSubject: $renderedSubject,
                    htmlBody: $renderedHtml,
                    senderName: $campaign->sender_name,
                    senderEmail: $campaign->sender_email,
                ));

            $messageId = $sentMessage?->getMessageId() ?? ('msg_' . Str::uuid());

            $recipient->update([
                'status' => CampaignRecipient::STATUS_DELIVERED,
                'provider_message_id' => $messageId,
                'sent_at' => now(),
                'delivered_at' => now(),
                'error_message' => null,
            ]);
        } catch (Throwable $e) {
            $isFinalAttempt = $this->attempts() >= $this->tries;

            $recipient->update([
                'status' => $isFinalAttempt ? CampaignRecipient::STATUS_FAILED : CampaignRecipient::STATUS_QUEUED,
                'error_message' => Str::limit($e->getMessage(), 500),
                'failed_at' => $isFinalAttempt ? now() : null,
            ]);

            $campaign->refreshCounts();

            if (! $isFinalAttempt) {
                throw $e;
            }
            return;
        }

        $campaign->refreshCounts();
    }

    public function failed(Throwable $exception): void
    {
        $recipient = CampaignRecipient::with('campaign')->find($this->campaignRecipientId);
        if (! $recipient) {
            return;
        }

        $recipient->update([
            'status' => CampaignRecipient::STATUS_FAILED,
            'error_message' => Str::limit($exception->getMessage(), 500),
            'failed_at' => now(),
        ]);

        $recipient->campaign?->refreshCounts();
    }
}
