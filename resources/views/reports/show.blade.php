@extends('layouts.app')

@section('title', 'Campaign Details - PulseCRM')
@section('header', 'Campaign Details & Recipient Statuses')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900">{{ $campaign->name }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium capitalize bg-blue-50 text-blue-700">{{ $campaign->status }}</span>
            </div>
            <p class="text-sm text-slate-600 mt-1">Subject: <span class="font-medium">{{ $campaign->subject }}</span></p>
            <p class="text-xs text-slate-500 mt-0.5">
                Sender: {{ $campaign->sender_name }} &lt;{{ $campaign->sender_email }}&gt; · Created by {{ $campaign->creator?->name ?? 'System' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
            @if(auth()->user()->hasPermission('campaigns.send'))
                @if($campaign->isEditable() && $campaign->total_recipients > 0)
                    <form method="POST" action="{{ route('campaigns.send-now', $campaign) }}">@csrf
                        <button type="submit" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Send Now</button>
                    </form>
                @endif
                @if($campaign->canBePaused())
                    <form method="POST" action="{{ route('campaigns.pause', $campaign) }}">@csrf
                        <button type="submit" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg">Pause</button>
                    </form>
                @elseif($campaign->status === 'paused')
                    <form method="POST" action="{{ route('campaigns.resume', $campaign) }}">@csrf
                        <button type="submit" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Resume</button>
                    </form>
                @endif
                @if($campaign->canBeCancelled())
                    <form method="POST" action="{{ route('campaigns.cancel', $campaign) }}" onsubmit="return confirm('Cancel all pending sends?')">@csrf
                        <button type="submit" class="px-3.5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">Cancel Pending</button>
                    </form>
                @endif
                @if($campaign->failed_count > 0)
                    <form method="POST" action="{{ route('campaigns.retry-failed', $campaign) }}">@csrf
                        <button type="submit" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg">Retry Failed ({{ $campaign->failed_count }})</button>
                    </form>
                @endif
            @endif
            <a href="{{ route('campaigns.preview', $campaign) }}" class="px-3.5 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50">Preview Email</a>
        </div>
    </div>

    <!-- Progress Bar & Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-4 text-center">
        <div class="bg-slate-50 rounded-lg p-3">
            <div class="text-xs text-slate-500">Total Valid</div>
            <div class="text-lg font-bold text-slate-900">{{ $campaign->total_recipients }}</div>
        </div>
        <div class="bg-slate-50 rounded-lg p-3">
            <div class="text-xs text-slate-500">Processed</div>
            <div class="text-lg font-bold text-blue-700">{{ $campaign->processed_count }}</div>
        </div>
        <div class="bg-emerald-50 rounded-lg p-3">
            <div class="text-xs text-emerald-700">Delivered</div>
            <div class="text-lg font-bold text-emerald-700">{{ $campaign->delivered_count }}</div>
        </div>
        <div class="bg-red-50 rounded-lg p-3">
            <div class="text-xs text-red-700">Failed</div>
            <div class="text-lg font-bold text-red-700">{{ $campaign->failed_count }}</div>
        </div>
        <div class="bg-amber-50 rounded-lg p-3">
            <div class="text-xs text-amber-700">Excluded</div>
            <div class="text-lg font-bold text-amber-700">{{ $campaign->excluded_recipients }}</div>
        </div>
    </div>

    <div>
        <div class="flex justify-between text-xs text-slate-600 mb-1">
            <span>Campaign Sending Progress</span>
            <span class="font-semibold">{{ $campaign->progressPercentage() }}%</span>
        </div>
        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-blue-600 transition-all" style="width: {{ $campaign->progressPercentage() }}%"></div>
        </div>
    </div>
</div>

<!-- Individual Recipient Statuses -->
<div class="bg-white rounded-xl border border-slate-200 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h3 class="font-semibold text-slate-900">Individual Recipient Statuses</h3>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search email or name..."
                   class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <select name="recipient_status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                <option value="">All Statuses</option>
                @foreach(['pending','queued','processing','sent','delivered','failed','cancelled','excluded'] as $st)
                    <option value="{{ $st }}" @selected($recipientStatus === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-lg text-sm">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 px-3">Recipient</th>
                    <th class="py-2.5 px-3">Company</th>
                    <th class="py-2.5 px-3">Source</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3">Attempts</th>
                    <th class="py-2.5 px-3">Sent / Delivered</th>
                    <th class="py-2.5 px-3">Notes / Error</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recipients as $recipient)
                    <tr>
                        <td class="py-2.5 px-3">
                            <div class="font-medium text-slate-900">{{ $recipient->name ?? '-' }}</div>
                            <div class="text-slate-500">{{ $recipient->email }}</div>
                        </td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $recipient->company_name ?? '-' }}</td>
                        <td class="py-2.5 px-3 uppercase text-slate-500">{{ $recipient->source_type }}</td>
                        <td class="py-2.5 px-3">
                            <span class="px-2 py-0.5 rounded-full font-medium capitalize
                                {{ match($recipient->status) {
                                    'delivered', 'sent' => 'bg-emerald-100 text-emerald-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                    'excluded', 'cancelled' => 'bg-amber-100 text-amber-800',
                                    'queued', 'processing' => 'bg-blue-100 text-blue-800',
                                    default => 'bg-slate-100 text-slate-700',
                                } }}">
                                {{ $recipient->status }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $recipient->attempts }}</td>
                        <td class="py-2.5 px-3 text-slate-500">
                            {{ $recipient->delivered_at?->format('M d, H:i:s') ?? $recipient->sent_at?->format('M d, H:i:s') ?? '-' }}
                        </td>
                        <td class="py-2.5 px-3 text-slate-600">
                            @if($recipient->error_message)
                                <span class="text-red-600">{{ $recipient->error_message }}</span>
                            @elseif($recipient->exclusion_reason)
                                <span class="text-amber-700">{{ $recipient->exclusion_reason }}</span>
                            @elseif($recipient->provider_message_id)
                                <span class="text-slate-400 font-mono">{{ Str::limit($recipient->provider_message_id, 24) }}</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-slate-500">No recipients match your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $recipients->links() }}</div>
</div>
@endsection
