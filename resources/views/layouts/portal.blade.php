<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'LISTOWISP Portal' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="min-h-screen flex flex-col">
    {{-- Top bar --}}
<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
    <div>
        <div class="text-xs uppercase tracking-wide text-slate-400">LISTOWISP</div>
        <div class="text-sm font-semibold">
            {{ $pageTitle ?? 'Portal Dashboard' }}
        </div>
    </div>
    <div class="flex items-center gap-4 text-xs text-slate-600">
        <span class="hidden sm:inline text-xs text-slate-400">
            {{ now()->format('Y-m-d H:i') }}
        </span>

        @auth
            <details class="relative">
                <summary class="list-none flex items-center gap-2 cursor-pointer">
                    @php
                        $u = auth()->user();
                        $initials = $u?->name
                            ? strtoupper(mb_substr($u->name, 0, 2))
                            : strtoupper(mb_substr($u->email ?? 'U', 0, 2));
                    @endphp
                    <div class="h-8 w-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs">
                        {{ $initials }}
                    </div>
                    <span class="hidden sm:inline text-xs text-slate-600">
                        {{ auth()->user()->email ?? 'unknown' }}
                    </span>
                </summary>
                <div class="absolute right-0 mt-2 w-44 bg-white border border-slate-200 rounded-lg shadow-lg py-1 text-xs z-50">
                    <a href="{{ route('portal.dashboard') }}"
                       class="block px-3 py-2 hover:bg-slate-50">
                        Profile
                    </a>
                    <div class="border-t border-slate-100 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-3 py-2 hover:bg-slate-50 text-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            </details>
        @endauth
    </div>
</header>
    {{-- Optional mini-nav for portal --}}
    <nav class="bg-slate-900 text-slate-100 text-xs">
        <div class="max-w-5xl mx-auto flex items-center gap-4 px-4 h-10">
            <a href="{{ route('portal.dashboard') }}"
               class="px-2 py-1 rounded hover:bg-slate-800 {{ request()->routeIs('portal.dashboard') ? 'bg-slate-800' : '' }}">
                Dashboard
            </a>
            {{-- Future: accounts, invoices, support, etc. --}}
        </div>
    </nav>

    {{-- Page content --}}
    <main class="flex-1 p-6">
        <div class="max-w-5xl mx-auto">
            @yield('content')
        </div>
    </main>

    <footer class="border-t border-slate-200 text-[11px] text-slate-400 py-2 text-center">
        LISTOWISP Portal • {{ now()->format('Y-m-d H:i') }}
    </footer>
</div>
</body>
</html>

