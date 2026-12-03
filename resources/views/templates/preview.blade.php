@extends('layouts.app')

@section('title', 'Template Preview - PulseCRM')
@section('header', 'Email Template Preview')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-5 py-4">
            <div class="text-xs text-slate-500 uppercase font-medium">Rendered Subject</div>
            <div class="text-base font-semibold text-slate-900 mt-0.5">{{ $renderedSubject }}</div>
        </div>
        <div class="p-6 bg-white">
            <div class="border border-slate-200 rounded-lg p-6 bg-white">
                {!! $renderedHtml !!}
            </div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900 mb-2">{{ $template->name }}</h2>
            <p class="text-xs text-slate-500 mb-4">Category: {{ $template->category }}</p>
            <div class="text-xs text-slate-600 bg-slate-50 rounded-lg p-3 space-y-1 mb-4">
                <div class="font-semibold text-slate-700">Sample Variables Used:</div>
                <div><code>@{{contact_name}}</code> → {{ $variables['contact_name'] }}</div>
                <div><code>@{{contact_email}}</code> → {{ $variables['contact_email'] }}</div>
                <div><code>@{{company_name}}</code> → {{ $variables['company_name'] }}</div>
            </div>
            <div class="flex flex-col gap-2">
                <a href="{{ route('templates.edit', $template) }}" class="text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                    Edit Template
                </a>
                <a href="{{ route('templates.index') }}" class="text-center px-4 py-2 border border-slate-300 rounded-lg text-sm text-slate-700 hover:bg-slate-50">
                    Back to Templates
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-2">Send Test Email</h3>
            <p class="text-xs text-slate-500 mb-3">Verify layout and variable rendering before using in a campaign.</p>
            <form method="POST" action="{{ route('templates.send-test', $template) }}" class="space-y-3">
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
