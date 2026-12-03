@extends('layouts.app')

@section('title', 'CRM Leads - PulseCRM')
@section('header', 'CRM Leads')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5">
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search leads..."
                   class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Search</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">Name</th>
                        <th class="py-2.5 px-3">Email</th>
                        <th class="py-2.5 px-3">Company</th>
                        <th class="py-2.5 px-3">Stage</th>
                        <th class="py-2.5 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($leads as $lead)
                        <tr>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $lead->name }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $lead->email }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $lead->company_name ?? '-' }}</td>
                            <td class="py-2.5 px-3 capitalize">{{ $lead->status }}</td>
                            <td class="py-2.5 px-3">
                                @if($lead->is_unsubscribed || $lead->is_suppressed)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-800">Excluded</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Active</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $leads->links() }}</div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="font-semibold text-slate-900 mb-4">Add Lead</h2>
        <form method="POST" action="{{ route('crm.leads.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Full Name</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Company Name</label>
                <input type="text" name="company_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Stage</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="qualified">Qualified</option>
                    <option value="converted">Converted</option>
                    <option value="lost">Lost</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium">
                Save Lead
            </button>
        </form>
    </div>
</div>
@endsection
