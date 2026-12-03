<?php

namespace App\Http\Controllers;

use App\Models\EmailCampaign;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignReportController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $status = trim((string) $request->query('status', ''));

        $campaigns = EmailCampaign::with('creator')
            ->where('company_id', $companyId)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_campaigns' => EmailCampaign::where('company_id', $companyId)->count(),
            'total_recipients' => EmailCampaign::where('company_id', $companyId)->sum('total_recipients'),
            'total_delivered' => EmailCampaign::where('company_id', $companyId)->sum('delivered_count'),
            'total_failed' => EmailCampaign::where('company_id', $companyId)->sum('failed_count'),
        ];

        return view('reports.index', compact('campaigns', 'summary', 'status'));
    }

    public function show(Request $request, EmailCampaign $campaign): View
    {
        abort_unless($campaign->company_id === $request->user()->company_id, 403);

        $recipientStatus = trim((string) $request->query('recipient_status', ''));
        $search = trim((string) $request->query('search', ''));

        $recipients = $campaign->recipients()
            ->when($recipientStatus !== '', fn ($q) => $q->where('status', $recipientStatus))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('email', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")))
            ->orderByRaw("CASE status WHEN 'failed' THEN 1 WHEN 'processing' THEN 2 WHEN 'queued' THEN 3 WHEN 'pending' THEN 4 WHEN 'delivered' THEN 5 ELSE 6 END")
            ->paginate(25)
            ->withQueryString();

        return view('reports.show', compact('campaign', 'recipients', 'recipientStatus', 'search'));
    }
}
