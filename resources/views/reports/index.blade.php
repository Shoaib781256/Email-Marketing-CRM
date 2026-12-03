@extends('layouts.app')

@section('title', 'Campaign History & Reports - PulseCRM')
@section('header', 'Campaign History & Reports')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Campaigns</div>
        <div class="mt-2 text-2xl font-bold text-slate-900">{{ $summary['total_campaigns'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Targeted Recipients</div>
        <div class="mt-2 text-2xl font-bold text-slate-900">{{ $summary['total_recipients'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Successfully Delivered</div>
        <div class="mt-2 text-2xl font-bold text-emerald-600">{{ $summary['total_delivered'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Failed Emails</div>
        <div class="mt-2 text-2xl font-bold text-red-600">{{ $summary['total_failed'] }}</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h2 class="font-semibold text-slate-900">Campaign Sending History</h2>
        <form method="GET" class="flex items-center gap-2">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                <option value="">All Statuses</option>
                @foreach(['draft','scheduled','queued','sending','paused','completed','cancelled','failed'] as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-lg text-sm">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="py-3 px-3">Campaign Name</th>
                    <th class="py-3 px-3">Email Subject</th>
                    <th class="py-3 px-3 text-right">Total</th>
                    <th class="py-3 px-3 text-right">Processed</th>
                    <th class="py-3 px-3 text-right">Delivered</th>
                    <th class="py-3 px-3 text-right">Failed</th>
                    <th class="py-3 px-3">Scheduled Date</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3">Created By</th>
                    <th class="py-3 px-3">Sending Date</th>
                    <th class="py-3 px-3 text-right">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($campaigns as $campaign)
                    <tr>
                        <td class="py-3 px-3 font-semibold text-slate-900">{{ $campaign->name }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $campaign->subject }}</td>
                        <td class="py-3 px-3 text-right font-medium">{{ $campaign->total_recipients }}</td>
                        <td class="py-3 px-3 text-right">{{ $campaign->processed_count }}</td>
                        <td class="py-3 px-3 text-right text-emerald-700 font-medium">{{ $campaign->delivered_count }}</td>
                        <td class="py-3 px-3 text-right text-red-600 font-medium">{{ $campaign->failed_count }}</td>
                        <td class="py-3 px-3 text-slate-500">
                            {{ $campaign->scheduled_at ? $campaign->scheduled_at->copy()->setTimezone($campaign->timezone ?? 'UTC')->format('M d, Y H:i') : '-' }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 rounded-full font-medium capitalize bg-slate-100 text-slate-700">
                                {{ $campaign->status }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-slate-600">{{ $campaign->creator?->name ?? '-' }}</td>
                        <td class="py-3 px-3 text-slate-500">{{ $campaign->sending_started_at?->format('M d, Y H:i') ?? '-' }}</td>
                        <td class="py-3 px-3 text-right">
                            <a href="{{ route('reports.show', $campaign) }}" class="text-blue-600 hover:underline font-medium">View Recipients</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="py-8 text-center text-slate-500">No campaign history yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $campaigns->links() }}</div>
</div>
@endsection
