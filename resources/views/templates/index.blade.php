@extends('layouts.app')

@section('title', 'Email Templates - PulseCRM')
@section('header', 'Email Templates')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search templates..."
               class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm w-56">
        <select name="category" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="archived" @selected($status === 'archived')>Archived</option>
            <option value="all" @selected($status === 'all')>All</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Filter</button>
    </form>

    <a href="{{ route('templates.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
        + Create Email Template
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($templates as $template)
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $template->category }}</span>
                    @if($template->is_archived)
                        <span class="px-2 py-0.5 rounded-full text-xs bg-slate-200 text-slate-600">Archived</span>
                    @endif
                </div>
                <h3 class="font-semibold text-slate-900 text-base">{{ $template->name }}</h3>
                <p class="text-xs text-slate-500 mt-1 line-clamp-2">Subject: {{ $template->subject }}</p>
                <p class="text-xs text-slate-400 mt-2">Updated {{ $template->updated_at->diffForHumans() }}</p>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs font-medium">
                <a href="{{ route('templates.preview', $template) }}" class="px-2.5 py-1.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700">Preview</a>
                <a href="{{ route('templates.edit', $template) }}" class="px-2.5 py-1.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700">Edit</a>

                <form method="POST" action="{{ route('templates.toggle-archive', $template) }}">
                    @csrf
                    <button type="submit" class="px-2.5 py-1.5 rounded bg-amber-50 hover:bg-amber-100 text-amber-700">
                        {{ $template->is_archived ? 'Restore' : 'Archive' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('templates.destroy', $template) }}" onsubmit="return confirm('Delete this template?')" class="ml-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2.5 py-1.5 rounded text-red-600 hover:bg-red-50">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">
            No email templates found. <a href="{{ route('templates.create') }}" class="text-blue-600 hover:underline">Create your first template</a>.
        </div>
    @endforelse
</div>

<div class="mt-6">{{ $templates->links() }}</div>
@endsection
