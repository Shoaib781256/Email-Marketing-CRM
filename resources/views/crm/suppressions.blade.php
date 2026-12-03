@extends('layouts.app')

@section('title', 'Email Suppressions - PulseCRM')
@section('header', 'Email Suppression List')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-600 mb-4">Emails listed here are automatically excluded from all outgoing email campaigns.</p>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 px-3">Email</th>
                    <th class="py-2.5 px-3">Reason</th>
                    <th class="py-2.5 px-3">Added</th>
                    <th class="py-2.5 px-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($suppressions as $item)
                    <tr>
                        <td class="py-2.5 px-3 font-medium">{{ $item->email }}</td>
                        <td class="py-2.5 px-3 capitalize">{{ $item->reason }}</td>
                        <td class="py-2.5 px-3 text-slate-500">{{ $item->created_at->format('M d, Y') }}</td>
                        <td class="py-2.5 px-3 text-right">
                            <form method="POST" action="{{ route('crm.suppressions.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-slate-500">No global suppressions.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $suppressions->links() }}</div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="font-semibold text-slate-900 mb-4">Add Suppression</h2>
        <form method="POST" action="{{ route('crm.suppressions.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Reason</label>
                <select name="reason" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="unsubscribed">Unsubscribed</option>
                    <option value="bounced">Bounced</option>
                    <option value="complaint">Spam Complaint</option>
                    <option value="manual">Manual Exclusion</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm font-medium">
                Add to Suppression List
            </button>
        </form>
    </div>
</div>
@endsection
