<?php

namespace App\Http\Controllers;

use App\Models\EmailCampaign;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class ScheduledCampaignController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = $request->user()->company_id;

        $scheduledCampaigns = EmailCampaign::with(['template', 'creator'])
            ->where('company_id', $companyId)
            ->where('status', EmailCampaign::STATUS_SCHEDULED)
            ->orderBy('scheduled_at')
            ->paginate(12);

        $draftCampaigns = EmailCampaign::where('company_id', $companyId)
            ->where('status', EmailCampaign::STATUS_DRAFT)
            ->where('total_recipients', '>', 0)
            ->orderBy('name')
            ->get();

        $timezones = [
            'UTC',
            'Asia/Kolkata',
            'America/New_York',
            'America/Chicago',
            'America/Los_Angeles',
            'Europe/London',
            'Europe/Berlin',
            'Asia/Dubai',
            'Asia/Singapore',
            'Australia/Sydney',
        ];

        return view('scheduled.index', compact('scheduledCampaigns', 'draftCampaigns', 'timezones'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'campaign_id' => ['required', 'exists:email_campaigns,id'],
            'schedule_date' => ['required', 'date'],
            'schedule_time' => ['required', 'date_format:H:i'],
            'timezone' => ['required', 'timezone'],
        ]);

        $campaign = EmailCampaign::findOrFail($data['campaign_id']);
        abort_unless($campaign->company_id === $request->user()->company_id, 403);
        abort_unless($campaign->total_recipients > 0, 422, 'Campaign has no valid recipients.');

        $scheduledAtUtc = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['schedule_date'] . ' ' . $data['schedule_time'],
            $data['timezone']
        )->setTimezone('UTC');

        if ($scheduledAtUtc->isPast()) {
            return back()->withErrors(['schedule_date' => 'Scheduled date and time must be in the future.']);
        }

        $campaign->update([
            'status' => EmailCampaign::STATUS_SCHEDULED,
            'scheduled_at' => $scheduledAtUtc,
            'timezone' => $data['timezone'],
        ]);

        return back()->with('success', "Campaign '{$campaign->name}' scheduled successfully.");
    }

    public function reschedule(Request $request, EmailCampaign $campaign): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);
        abort_unless($campaign->status === EmailCampaign::STATUS_SCHEDULED, 422);

        $data = $request->validate([
            'schedule_date' => ['required', 'date'],
            'schedule_time' => ['required', 'date_format:H:i'],
            'timezone' => ['required', 'timezone'],
        ]);

        $scheduledAtUtc = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['schedule_date'] . ' ' . $data['schedule_time'],
            $data['timezone']
        )->setTimezone('UTC');

        if ($scheduledAtUtc->isPast()) {
            return back()->withErrors(['schedule_date' => 'Rescheduled date and time must be in the future.']);
        }

        $campaign->update([
            'scheduled_at' => $scheduledAtUtc,
            'timezone' => $data['timezone'],
        ]);

        return back()->with('success', "Campaign '{$campaign->name}' rescheduled.");
    }

    public function cancel(Request $request, EmailCampaign $campaign): RedirectResponse
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);
        abort_unless($campaign->status === EmailCampaign::STATUS_SCHEDULED, 422);

        $campaign->update([
            'status' => EmailCampaign::STATUS_CANCELLED,
        ]);

        return back()->with('success', "Scheduled campaign '{$campaign->name}' cancelled.");
    }

    public function processDue(): RedirectResponse
    {
        Artisan::call('campaigns:process-scheduled');
        $output = trim(Artisan::output());

        return back()->with('success', $output ?: 'Scheduler check completed.');
    }
}
