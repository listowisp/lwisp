<x-guest-layout :title="'LISTOWISP Login'">
    <h1 class="text-lg font-semibold text-slate-100 mb-4 text-center">
        Admin Login
    </h1>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-400 bg-red-950/40 border border-red-700/60 rounded-md px-3 py-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-medium text-slate-300 mb-1">
                Email
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="w-full rounded-md border border-slate-700 bg-slate-900/80 text-slate-100 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
            >
        </div>

        <div>
            <label for="password" class="block text-xs font-medium text-slate-300 mb-1">
                Password
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                class="w-full rounded-md border border-slate-700 bg-slate-900/80 text-slate-100 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
            >
        </div>

        <div class="flex items-center justify-between text-xs text-slate-400">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-900 text-orange-500">
                <span>Remember me</span>
            </label>
        </div>

        <button
            type="submit"
            class="w-full mt-2 inline-flex items-center justify-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-sm font-semibold text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 focus:ring-offset-slate-900"
        >
            Login
        </button>
    </form>
</x-guest-layout>

