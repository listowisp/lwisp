@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">Welcome, {{ auth()->user()->name ?? 'Admin' }}</h1>
                <p class="text-sm text-slate-500">
                    This is your LISTOWISP admin dashboard. We’ll evolve this into tiles for customers, network, billing, and more.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="text-xs uppercase tracking-wide text-slate-400 mb-1">Environment</div>
                <div class="text-sm font-semibold text-slate-800">{{ strtoupper(app()->environment()) }}</div>
                <div class="text-xs text-slate-400 mt-1">App: {{ config('app.name') }}</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="text-xs uppercase tracking-wide text-slate-400 mb-1">Database</div>
                <div class="text-sm font-semibold text-slate-800">{{ config('database.connections.mysql.database') }}</div>
                <div class="text-xs text-slate-400 mt-1">User: {{ config('database.connections.mysql.username') }}</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="text-xs uppercase tracking-wide text-slate-400 mb-1">Session / Cache</div>
                <div class="text-sm font-semibold text-slate-800">
                    Session: {{ config('session.driver') }}
                </div>
                <div class="text-xs text-slate-400 mt-1">
                    Cache: {{ config('cache.default') ?? config('cache.store') }}
                </div>
            </div>
        </div>
    </div>
@endsection

