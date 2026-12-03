<?php

namespace App\Console\Commands;

use App\Models\EmailCampaign;
use App\Services\CampaignDispatcher;
use Illuminate\Console\Command;

class ProcessScheduledCampaigns extends Command
{
    protected $signature = 'campaigns:process-scheduled';

    protected $description = 'Dispatch email campaigns whose scheduled UTC time has arrived';

    public function handle(CampaignDispatcher $dispatcher): int
    {
        $dueCampaigns = EmailCampaign::query()
            ->where('status', EmailCampaign::STATUS_SCHEDULED)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now('UTC'))
            ->get();

        if ($dueCampaigns->isEmpty()) {
            $this->info('No scheduled campaigns due.');
            return self::SUCCESS;
        }

        foreach ($dueCampaigns as $campaign) {
            $count = $dispatcher->dispatch($campaign);
            $this->info("Dispatched campaign #{$campaign->id} ({$campaign->name}) to {$count} recipients.");
        }

        return self::SUCCESS;
    }
}
