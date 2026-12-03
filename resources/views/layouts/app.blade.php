<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Email Marketing CRM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .editor-content:focus { outline: none; }
        .editor-content h1, .editor-content h2, .editor-content h3 { font-weight: 700; margin: 0.5rem 0; }
        .editor-content h2 { font-size: 1.25rem; }
        .editor-content ul { list-style: disc; padding-left: 1.5rem; margin: 0.5rem 0; }
        .editor-content ol { list-style: decimal; padding-left: 1.5rem; margin: 0.5rem 0; }
        .editor-content p { margin: 0.4rem 0; }
        .editor-content a { color: #2563eb; text-decoration: underline; }
        .editor-content img { max-width: 100%; height: auto; border-radius: 6px; margin: 8px 0; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-200 flex-shrink-0 flex flex-col">
        <div class="px-6 py-5 border-b border-slate-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white">EM</div>
                <div>
                    <div class="font-semibold text-white leading-tight">PulseCRM</div>
                    <div class="text-xs text-slate-400">Email Marketing</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto text-sm">
            <div>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>Dashboard</span>
                </a>
            </div>

            <div>
                <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Email Marketing</div>
                <div class="space-y-1">
                    @if(auth()->user()->hasPermission('templates.manage'))
                        <a href="{{ route('templates.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('templates.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Email Templates
                        </a>
                    @endif
                    @if(auth()->user()->hasPermission('campaigns.manage'))
                        <a href="{{ route('campaigns.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('campaigns.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Email Campaigns
                        </a>
                    @endif
                    @if(auth()->user()->hasPermission('campaigns.schedule'))
                        <a href="{{ route('scheduled.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('scheduled.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Scheduled Campaigns
                        </a>
                    @endif
                    @if(auth()->user()->hasPermission('reports.view'))
                        <a href="{{ route('reports.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Campaign History &amp; Reports
                        </a>
                    @endif
                </div>
            </div>

            @if(auth()->user()->hasPermission('contacts.manage'))
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">CRM Directory</div>
                    <div class="space-y-1">
                        <a href="{{ route('crm.contacts') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('crm.contacts*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Contacts
                        </a>
                        <a href="{{ route('crm.leads') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('crm.leads*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Leads
                        </a>
                        <a href="{{ route('crm.suppressions') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('crm.suppressions*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Suppressions
                        </a>
                    </div>
                </div>
            @endif

            @if(auth()->user()->isAdmin())
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Administration</div>
                    <div class="space-y-1">
                        <a href="{{ route('team.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('team.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                            Team Users
                        </a>
                    </div>
                </div>
            @endif
        </nav>

        <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
            <div class="font-medium text-slate-200">{{ auth()->user()->company?->name ?? 'CRM Workspace' }}</div>
            <div class="mt-0.5">Role: <span class="uppercase text-blue-400 font-semibold">{{ auth()->user()->role }}</span></div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h1>

            <div class="flex items-center gap-4 text-sm">
                <div class="text-right">
                    <div class="font-medium text-slate-800">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3800,
        timerProgressBar: true,
    });

    @if(session('success'))
        Toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif

    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Error', text: @json(session('error')), confirmButtonColor: '#2563eb' });
    @endif

    @if(session('info'))
        Toast.fire({ icon: 'info', title: @json(session('info')) });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Please check the form',
            html: `{!! '<ul class="text-left text-sm space-y-1">' . implode('', array_map(fn($e) => '<li>• ' . e($e) . '</li>', $errors->all())) . '</ul>' !!}`,
            confirmButtonColor: '#2563eb'
        });
    @endif
});
</script>
</body>
</html>
