@extends('layouts.app')

@section('title', 'Scheduled Campaigns - PulseCRM')
@section('header', 'Scheduled Email Campaigns')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-900">Upcoming Scheduled Campaigns</h2>
            <form method="POST" action="{{ route('scheduled.process-due') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-50">
                    Run Due Scheduler Now
                </button>
            </form>
        </div>

        <div class="space-y-4">
            @forelse($scheduledCampaigns as $campaign)
                @php
                    $tz = $campaign->timezone ?? 'UTC';
                    $localTime = $campaign->scheduled_at?->copy()->setTimezone($tz);
                @endphp
                <div class="border border-slate-200 rounded-xl p-4 space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('reports.show', $campaign) }}" class="font-semibold text-slate-900 hover:text-blue-600">{{ $campaign->name }}</a>
                            <div class="text-xs text-slate-500">{{ $campaign->subject }} · {{ $campaign->total_recipients }} recipients</div>
                        </div>
                        <div class="text-right text-xs">
                            <div class="font-semibold text-indigo-700">{{ $localTime?->format('M d, Y H:i') }}</div>
                            <div class="text-slate-500">{{ $tz }}</div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <form method="POST" action="{{ route('scheduled.reschedule', $campaign) }}" class="flex flex-wrap items-center gap-2 text-xs">
                            @csrf
                            <input type="date" name="schedule_date" value="{{ $localTime?->format('Y-m-d') }}" required class="rounded border border-slate-300 px-2 py-1">
                            <input type="time" name="schedule_time" value="{{ $localTime?->format('H:i') }}" required class="rounded border border-slate-300 px-2 py-1">
                            <select name="timezone" class="rounded border border-slate-300 px-2 py-1">
                                @foreach($timezones as $zone)
                                    <option value="{{ $zone }}" @selected($tz === $zone)>{{ $zone }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Reschedule</button>
                        </form>

                        <form method="POST" action="{{ route('scheduled.cancel', $campaign) }}" onsubmit="return confirm('Cancel this scheduled campaign?')">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-red-50 text-red-700 rounded hover:bg-red-100 text-xs font-medium">Cancel Schedule</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-6 text-center">No campaigns are currently scheduled.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $scheduledCampaigns->links() }}</div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="font-semibold text-slate-900 mb-3">Schedule a Draft Campaign</h2>
        @if($draftCampaigns->isEmpty())
            <p class="text-xs text-slate-500">No draft campaigns with recipients available. <a href="{{ route('campaigns.create') }}" class="text-blue-600 hover:underline">Create a campaign</a> first.</p>
        @else
            <form method="POST" action="{{ route('scheduled.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Select Campaign</label>
                    <select name="campaign_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($draftCampaigns as $draft)
                            <option value="{{ $draft->id }}">{{ $draft->name }} ({{ $draft->total_recipients }} recipients)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Sending Date</label>
                    <input type="date" name="schedule_date" value="{{ now()->addDay()->format('Y-m-d') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Sending Time</label>
                    <input type="time" name="schedule_time" value="09:00" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Timezone</label>
                    <select name="timezone" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($timezones as $zone)
                            <option value="{{ $zone }}" @selected($zone === 'Asia/Kolkata')>{{ $zone }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg text-sm font-medium">
                    Schedule Campaign
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
