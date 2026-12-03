@extends('layouts.app')

@section('title', 'Create Email Template - PulseCRM')
@section('header', 'Create Email Template')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('templates.store') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Template Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Monthly Customer Digest"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <select name="category" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email Subject</label>
            <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="e.g. Welcome to @{{company_name}}, @{{contact_name}}!"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <p class="text-xs text-slate-500 mt-1">Supports dynamic variables: <code>@{{contact_name}}</code>, <code>@{{contact_email}}</code>, <code>@{{company_name}}</code></p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Email Content (HTML Editor)</label>
            @include('partials.html-editor', ['initialHtml' => old('html_content', '<p>Hi {{contact_name}},</p><p>Welcome to <strong>{{company_name}}</strong>!</p>'), 'variables' => $variables])
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                Save &amp; Preview Template
            </button>
            <a href="{{ route('templates.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
</div>
@endsection
