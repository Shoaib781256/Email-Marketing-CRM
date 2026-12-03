@extends('layouts.app')

@section('title', 'CRM Contacts - PulseCRM')
@section('header', 'CRM Contacts')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5">
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search contacts..."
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
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($contacts as $contact)
                        <tr>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $contact->name }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $contact->email }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $contact->company_name ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                @if($contact->is_unsubscribed)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Unsubscribed</span>
                                @elseif($contact->is_suppressed)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-800">Suppressed</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Subscribed</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <form method="POST" action="{{ route('crm.contacts.toggle-unsubscribe', $contact) }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-blue-600 hover:underline">
                                        {{ $contact->is_unsubscribed ? 'Re-subscribe' : 'Unsubscribe' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $contacts->links() }}</div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="font-semibold text-slate-900 mb-4">Add Contact</h2>
        <form method="POST" action="{{ route('crm.contacts.store') }}" class="space-y-3">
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
                <label class="block text-xs font-medium text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium">
                Save Contact
            </button>
        </form>
    </div>
</div>
@endsection
