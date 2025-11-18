<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'LISTOWISP Admin' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="min-h-screen flex">

    {{-- Mobile backdrop for sidebar --}}
    <div data-sidebar-backdrop
         class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"></div>

    {{-- Sidebar (off-canvas on mobile, static on desktop) --}}
    <aside data-sidebar
           class="fixed inset-y-0 left-0 z-40 w-64 transform -translate-x-full md:translate-x-0 md:static md:flex transition-transform duration-200 bg-slate-950 text-slate-100 flex flex-col">

        {{-- Brand --}}
        <div class="h-16 flex items-center px-4 border-b border-slate-800">
            <div class="h-9 w-9 rounded-lg bg-orange-500 flex items-center justify-center font-bold text-white mr-2">
                LW
            </div>
            <div>
                <div class="text-base md:text-lg font-semibold tracking-wide">LISTOWISP</div>
                <div class="text-[11px] text-slate-400">Admin Portal</div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-1 text-[14px]">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900' : '' }}">
                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                <span>Dashboard</span>
            </a>

            {{-- Core --}}
            <div class="mt-4 lw-nav-section px-3">
                Core
            </div>

            @can('customers.access')
                <a href="{{ route('admin.customers.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.customers.*') ? 'bg-slate-900' : '' }}">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    <span>Customers</span>
                </a>
            @endcan

            {{-- Network / Infra --}}
            <div class="mt-4 lw-nav-section px-3">
                Network / Infra
            </div>

            @can('locations.view')
                <a href="{{ route('admin.locations.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.locations.*') ? 'bg-slate-900' : '' }}">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    <span>Locations</span>
                </a>
            @endcan
@can('sites.view')
    <a href="{{ route('admin.sites.index') }}"
       class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.sites.*') ? 'bg-slate-900' : '' }}">
        <span class="w-2 h-2 rounded-full bg-slate-600"></span>
        <span>Sites</span>
    </a>
@endcan
            @can('network.view')
                <a href="{{ route('admin.network.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.network.*') ? 'bg-slate-900' : '' }}">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    <span>Network</span>
                </a>
            @endcan

            {{-- Billing --}}
            <div class="mt-4 lw-nav-section px-3">
                Billing
            </div>

            @can('billing.access')
                <a href="{{ route('admin.billing.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.billing.*') ? 'bg-slate-900' : '' }}">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    <span>Billing</span>
                </a>
            @endcan

            {{-- System --}}
            <div class="mt-4 lw-nav-section px-3">
                System
            </div>

            @can('settings.access')
                <a href="{{ route('admin.settings.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.settings.*') ? 'bg-slate-900' : '' }}">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    <span>Settings</span>
                </a>
            @endcan

            @can('system.info.view')
                <a href="{{ route('admin.system-info') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.system-info') ? 'bg-slate-900' : '' }}">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    <span>System Info</span>
                </a>
            @endcan
        </nav>


    </aside>

    {{-- Main content --}}
    <div class="flex-1 flex flex-col">
        {{-- Top bar --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-6">

<div class="flex items-center gap-3">
    {{-- Hamburger on mobile --}}
    <button ...>...</button>

    <div>
        <div class="lw-nav-section">
            LISTOWISP
        </div>
        <div class="lw-page-title">
            {{ $pageTitle ?? 'Dashboard' }}
        </div>
    </div>
</div>

<div class="flex items-center gap-4">
    <span class="hidden sm:inline text-xs text-slate-400">
        {{ now()->format('Y-m-d H:i') }}
    </span>

    @auth
        @php
            $u = auth()->user();
            $initials = $u?->name
                ? strtoupper(mb_substr($u->name, 0, 2))
                : strtoupper(mb_substr($u->email ?? 'U', 0, 2));
        @endphp

        <div class="relative" data-user-menu-wrapper>
            {{-- Button --}}
            <button type="button"
                    class="flex items-center gap-2 rounded-full border border-slate-200 px-2 py-1 hover:bg-slate-50"
                    data-user-menu-toggle>
                <div class="h-8 w-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs">
                    {{ $initials }}
                </div>
                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-xs text-slate-700">
                        {{ $u->name ?? 'User' }}
                    </span>
                    <span class="text-[10px] text-slate-400">
                        {{ $u->email ?? '' }}
                    </span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-3 w-3 text-slate-400 hidden sm:block"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </button>

	    {{-- Dropdown --}}

<div data-user-menu
     class="hidden absolute right-0 mt-2 w-40 rounded-lg border border-slate-200 bg-white shadow-lg text-xs overflow-hidden z-50">
    @if (Route::has('profile.edit'))
        <a href="{{ route('profile.edit') }}"
           class="block px-3 py-2 hover:bg-slate-50 text-slate-700">
            Profile
        </a>
        <div class="border-t border-slate-100"></div>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="w-full text-left px-3 py-2 hover:bg-slate-50 text-red-600">
            Logout
        </button>
    </form>
</div>

        </div>
    @endauth
</div>

        </header>

        {{-- Page content --}}
        <main class="flex-1 p-4 md:p-6">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>

