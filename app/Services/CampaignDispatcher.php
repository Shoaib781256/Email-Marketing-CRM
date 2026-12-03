<?php

namespace App\Services;

use App\Jobs\SendCampaignEmailJob;
use App\Models\CampaignRecipient;
use App\Models\EmailCampaign;

class CampaignDispatcher
{
    public function dispatch(EmailCampaign $campaign): int
    {
        $recipients = $campaign->recipients()
            ->where('status', CampaignRecipient::STATUS_PENDING)
            ->get();

        if ($recipients->isEmpty()) {
            return 0;
        }

        $campaign->update([
            'status' => EmailCampaign::STATUS_QUEUED,
            'sending_started_at' => $campaign->sending_started_at ?? now(),
            'sending_completed_at' => null,
        ]);

        $dispatched = 0;
        foreach ($recipients as $recipient) {
            $recipient->update(['status' => CampaignRecipient::STATUS_QUEUED]);
            SendCampaignEmailJob::dispatch($recipient->id);
            $dispatched++;
        }

        $campaign->refreshCounts();

        return $dispatched;
    }

    public function retryFailed(EmailCampaign $campaign): int
    {
        $failedRecipients = $campaign->recipients()
            ->where('status', CampaignRecipient::STATUS_FAILED)
            ->get();

        if ($failedRecipients->isEmpty()) {
            return 0;
        }

        $campaign->update([
            'status' => EmailCampaign::STATUS_QUEUED,
            'sending_completed_at' => null,
        ]);

        $count = 0;
        foreach ($failedRecipients as $recipient) {
            $recipient->update([
                'status' => CampaignRecipient::STATUS_QUEUED,
                'error_message' => null,
                'failed_at' => null,
            ]);
            SendCampaignEmailJob::dispatch($recipient->id);
            $count++;
        }

        $campaign->refreshCounts();

        return $count;
    }
}
