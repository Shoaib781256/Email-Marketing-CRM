@extends('layouts.app')

@section('title', 'Email Campaigns - PulseCRM')
@section('header', 'Email Campaigns')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search campaigns..."
               class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm w-56">
        <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(['draft','scheduled','queued','sending','paused','completed','cancelled','failed'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Filter</button>
    </form>

    <a href="{{ route('campaigns.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
        + Create Campaign
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">Campaign</th>
                <th class="py-3 px-4">Sender</th>
                <th class="py-3 px-4">Progress</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4">Scheduled / Sent</th>
                <th class="py-3 px-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($campaigns as $campaign)
                <tr>
                    <td class="py-3 px-4">
                        <a href="{{ route('reports.show', $campaign) }}" class="font-semibold text-slate-900 hover:text-blue-600">{{ $campaign->name }}</a>
                        <div class="text-xs text-slate-500">{{ $campaign->subject }}</div>
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-600">
                        <div>{{ $campaign->sender_name }}</div>
                        <div class="text-slate-400">{{ $campaign->sender_email }}</div>
                    </td>
                    <td class="py-3 px-4 w-48">
                        <div class="flex items-center justify-between text-xs text-slate-600 mb-1">
                            <span>{{ $campaign->processed_count }} / {{ $campaign->total_recipients }}</span>
                            <span>{{ $campaign->progressPercentage() }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600" style="width: {{ $campaign->progressPercentage() }}%"></div>
                        </div>
                        <div class="text-[11px] text-slate-400 mt-1">
                            {{ $campaign->delivered_count }} delivered · {{ $campaign->failed_count }} failed
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium capitalize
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
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-500">
                        @if($campaign->scheduled_at && $campaign->status === 'scheduled')
                            {{ $campaign->scheduled_at->copy()->setTimezone($campaign->timezone ?? 'UTC')->format('M d, Y H:i') }} ({{ $campaign->timezone ?? 'UTC' }})
                        @elseif($campaign->sending_started_at)
                            {{ $campaign->sending_started_at->format('M d, Y H:i') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="py-3 px-4 text-right space-x-2 text-xs font-medium whitespace-nowrap">
                        <a href="{{ route('campaigns.preview', $campaign) }}" class="text-slate-700 hover:underline">Preview</a>
                        @if($campaign->isEditable())
                            <a href="{{ route('campaigns.edit', $campaign) }}" class="text-blue-600 hover:underline">Edit</a>
                        @endif
                        <a href="{{ route('reports.show', $campaign) }}" class="text-indigo-600 hover:underline">Details</a>

                        @if($campaign->canBePaused() && auth()->user()->hasPermission('campaigns.send'))
                            <form method="POST" action="{{ route('campaigns.pause', $campaign) }}" class="inline">@csrf
                                <button type="submit" class="text-amber-600 hover:underline">Pause</button>
                            </form>
                        @elseif($campaign->status === 'paused' && auth()->user()->hasPermission('campaigns.send'))
                            <form method="POST" action="{{ route('campaigns.resume', $campaign) }}" class="inline">@csrf
                                <button type="submit" class="text-emerald-600 hover:underline">Resume</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-500">No campaigns found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $campaigns->links() }}</div>
@endsection
