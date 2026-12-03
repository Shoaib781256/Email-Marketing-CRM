@extends('layouts.app')

@section('title', 'Edit Email Template - PulseCRM')
@section('header', 'Edit Email Template')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('templates.update', $template) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Template Name</label>
                <input type="text" name="name" value="{{ old('name', $template->name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <select name="category" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $template->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email Subject</label>
            <input type="text" name="subject" value="{{ old('subject', $template->subject) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Email Content (HTML Editor)</label>
            @include('partials.html-editor', ['initialHtml' => old('html_content', $template->html_content), 'variables' => $variables])
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                Update Template
            </button>
            <a href="{{ route('templates.preview', $template) }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Preview</a>
        </div>
    </form>
</div>
@endsection
