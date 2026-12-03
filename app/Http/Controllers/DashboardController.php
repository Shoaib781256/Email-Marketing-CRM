<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\EmailCampaign;
use App\Models\EmailTemplate;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = $request->user()->company_id;

        $stats = [
            'contacts' => Contact::where('company_id', $companyId)->count(),
            'leads' => Lead::where('company_id', $companyId)->count(),
            'templates' => EmailTemplate::where('company_id', $companyId)->where('is_archived', false)->count(),
            'campaigns' => EmailCampaign::where('company_id', $companyId)->count(),
            'scheduled' => EmailCampaign::where('company_id', $companyId)->where('status', EmailCampaign::STATUS_SCHEDULED)->count(),
            'delivered' => EmailCampaign::where('company_id', $companyId)->sum('delivered_count'),
            'failed' => EmailCampaign::where('company_id', $companyId)->sum('failed_count'),
        ];

        $recentCampaigns = EmailCampaign::with('creator')
            ->where('company_id', $companyId)
            ->latest()
            ->take(5)
            ->get();

        $upcomingScheduled = EmailCampaign::where('company_id', $companyId)
            ->where('status', EmailCampaign::STATUS_SCHEDULED)
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentCampaigns', 'upcomingScheduled'));
    }
}
