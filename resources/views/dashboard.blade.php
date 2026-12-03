@extends('layouts.app')

@section('title', 'Dashboard - PulseCRM')
@section('header', 'Email Marketing Dashboard')

@section('content')
<!-- Welcome & Quick Actions Banner -->
<div class="bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-900 rounded-2xl p-6 mb-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="text-xs uppercase tracking-wider text-blue-300 font-semibold">{{ auth()->user()->company?->name ?? 'CRM Workspace' }}</div>
        <h2 class="text-xl font-bold mt-1">Welcome back, {{ auth()->user()->name }}</h2>
        <p class="text-sm text-slate-300 mt-0.5">Monitor your email templates, bulk queue campaigns, and delivery performance.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5 text-xs font-medium">
        @if(auth()->user()->hasPermission('templates.manage'))
            <a href="{{ route('templates.create') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 transition">
                + New Template
            </a>
        @endif
        @if(auth()->user()->hasPermission('campaigns.manage'))
            <a href="{{ route('campaigns.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white shadow-sm transition">
                + New Campaign
            </a>
        @endif
        @if(auth()->user()->hasPermission('reports.view'))
            <a href="{{ route('reports.index') }}" class="px-4 py-2.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 transition">
                View Reports
            </a>
        @endif
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">CRM Audience</span>
            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">CRM</span>
        </div>
        <div class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['contacts'] + $stats['leads'] }}</div>
        <div class="mt-1 text-xs text-slate-500">{{ $stats['contacts'] }} contacts · {{ $stats['leads'] }} leads</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Active Templates</span>
            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">TPL</span>
        </div>
        <div class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['templates'] }}</div>
        <div class="mt-1 text-xs text-slate-500">Reusable HTML designs</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Campaigns</span>
            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">CMP</span>
        </div>
        <div class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['campaigns'] }}</div>
        <div class="mt-1 text-xs text-slate-500">{{ $stats['scheduled'] }} scheduled</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Emails Delivered</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">OK</span>
        </div>
        <div class="mt-3 text-3xl font-bold text-emerald-600">{{ $stats['delivered'] }}</div>
        <div class="mt-1 text-xs text-red-600 font-medium">{{ $stats['failed'] }} failed</div>
    </div>
</div>

<!-- Recent & Scheduled -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-900">Recent Campaigns</h2>
            @if(auth()->user()->hasPermission('campaigns.manage'))
                <a href="{{ route('campaigns.index') }}" class="text-xs font-medium text-blue-600 hover:underline">View all</a>
            @endif
        </div>
        @forelse($recentCampaigns as $campaign)
            <div class="py-3 border-b last:border-b-0 border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <a href="{{ route('reports.show', $campaign) }}" class="font-medium text-sm text-slate-900 hover:text-blue-600 truncate block">{{ $campaign->name }}</a>
                    <div class="text-xs text-slate-500">{{ $campaign->total_recipients }} recipients · {{ $campaign->delivered_count }} delivered</div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-medium capitalize shrink-0
                    {{ match($campaign->status) {
                        'completed' => 'bg-emerald-100 text-emerald-800',
                        'sending', 'queued' => 'bg-blue-100 text-blue-800',
                        'scheduled' => 'bg-indigo-100 text-indigo-800',
                        'paused' => 'bg-amber-100 text-amber-800',
                        'failed', 'cancelled' => 'bg-red-100 text-red-800',
                        default => 'bg-slate-100 text-slate-700',
                    } }}">
                    {{ $campaign->status }}
                </span>
            </div>
        @empty
            <p class="text-sm text-slate-500 py-4 text-center">No campaigns yet.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-900">Upcoming Scheduled Campaigns</h2>
            @if(auth()->user()->hasPermission('campaigns.schedule'))
                <a href="{{ route('scheduled.index') }}" class="text-xs font-medium text-blue-600 hover:underline">Manage Schedule</a>
            @endif
        </div>
        @forelse($upcomingScheduled as $scheduled)
            <div class="py-3 border-b last:border-b-0 border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="font-medium text-sm text-slate-900 truncate">{{ $scheduled->name }}</div>
                    <div class="text-xs text-slate-500">
                        {{ $scheduled->scheduled_at?->copy()->setTimezone($scheduled->timezone ?? 'UTC')->format('M d, Y H:i') }} ({{ $scheduled->timezone ?? 'UTC' }})
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium shrink-0">
                    {{ $scheduled->total_recipients }} recipients
                </span>
            </div>
        @empty
            <p class="text-sm text-slate-500 py-4 text-center">No upcoming scheduled campaigns.</p>
        @endforelse
    </div>
</div>
@endsection
