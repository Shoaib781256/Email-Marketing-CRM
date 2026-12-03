@extends('layouts.app')

@section('title', 'Campaign Preview - PulseCRM')
@section('header', 'Campaign Preview')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-5 py-4 space-y-1">
            <div class="text-xs text-slate-500">From: <span class="font-medium text-slate-800">{{ $campaign->sender_name }} &lt;{{ $campaign->sender_email }}&gt;</span></div>
            <div class="text-base font-semibold text-slate-900">{{ $renderedSubject }}</div>
        </div>
        <div class="p-6">
            <div class="border border-slate-200 rounded-lg p-6 bg-white">
                {!! $renderedHtml !!}
            </div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h2 class="font-semibold text-slate-900">{{ $campaign->name }}</h2>
            <div class="text-xs text-slate-600 space-y-1">
                <div>Status: <span class="font-semibold uppercase">{{ $campaign->status }}</span></div>
                <div>Valid Recipients: <span class="font-semibold text-slate-900">{{ $campaign->total_recipients }}</span></div>
                <div>Excluded (Unsubscribed/Suppressed): <span class="font-semibold text-amber-700">{{ $campaign->excluded_recipients }}</span></div>
            </div>

            <div class="pt-2 flex flex-col gap-2">
                @if($campaign->isEditable() && $campaign->total_recipients > 0 && auth()->user()->hasPermission('campaigns.send'))
                    <form method="POST" action="{{ route('campaigns.send-now', $campaign) }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium">
                            Send Campaign Now (Queue)
                        </button>
                    </form>
                @endif
                @if($campaign->isEditable())
                    <a href="{{ route('campaigns.edit', $campaign) }}" class="text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                        Edit Campaign
                    </a>
                @endif
                <a href="{{ route('reports.show', $campaign) }}" class="text-center px-4 py-2 border border-slate-300 rounded-lg text-sm text-slate-700 hover:bg-slate-50">
                    View Campaign Report
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-2">Send Test Email</h3>
            <form method="POST" action="{{ route('campaigns.send-test', $campaign) }}" class="space-y-3">
                @csrf
                <input type="email" name="test_email" value="{{ auth()->user()->email }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white py-2 rounded-lg text-sm font-medium">
                    Send Test Email
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
