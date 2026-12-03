@extends('layouts.app')

@section('title', 'Team Users - PulseCRM')
@section('header', 'Team Users')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="font-semibold text-slate-900 mb-4">{{ auth()->user()->company?->name }} — Users</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">Name</th>
                        <th class="py-2.5 px-3">Email</th>
                        <th class="py-2.5 px-3">Role</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $member)
                        <tr>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $member->name }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $member->email }}</td>
                            <td class="py-2.5 px-3 uppercase text-xs font-semibold text-blue-700">{{ $member->role }}</td>
                            <td class="py-2.5 px-3">
                                @if($member->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Active</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-800">Inactive</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                @if($member->id !== auth()->id())
                                    <form method="POST" action="{{ route('team.toggle-active', $member) }}">
                                        @csrf
                                        <button type="submit" class="text-xs text-blue-600 hover:underline">
                                            {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">You</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="font-semibold text-slate-900 mb-4">Add Team User</h2>
        <form method="POST" action="{{ route('team.store') }}" class="space-y-3">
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
                <label class="block text-xs font-medium text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Role</label>
                <select name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="marketer">Marketer (Templates, Campaigns &amp; Reports)</option>
                    <option value="viewer">Viewer (Reports Only)</option>
                    <option value="admin">Admin (Full Access)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium">
                Create Team User
            </button>
        </form>
    </div>
</div>
@endsection
