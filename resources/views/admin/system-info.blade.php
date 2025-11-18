@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">System Information</h1>
                <p class="text-sm text-slate-500">
                    Snapshot of the LISTOWISP application, framework, and server environment.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            {{-- Application --}}
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-xs uppercase tracking-wide text-slate-500 mb-2">Application</h2>
                <dl class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Name</dt>
                        <dd class="font-medium text-slate-800">{{ $appName }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Environment</dt>
                        <dd class="font-medium text-slate-800">{{ strtoupper($appEnv) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">URL</dt>
                        <dd class="font-mono text-xs text-slate-700">{{ $appUrl }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Debug</dt>
                        <dd class="font-medium">
                            <span class="{{ $appDebug ? 'text-orange-600' : 'text-emerald-600' }}">
                                {{ $appDebug ? 'ENABLED' : 'disabled' }}
                            </span>
                        </dd>
                    </div>
                    @if($appVersion)
                        <div class="flex justify-between">
                            <dt class="text-slate-500">App Version</dt>
                            <dd class="font-mono text-xs text-slate-800">{{ $appVersion }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Framework --}}
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-xs uppercase tracking-wide text-slate-500 mb-2">Framework</h2>
                <dl class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Laravel</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $laravelVersion }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">PHP</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $phpVersion }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Session Driver</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $sessionDriver }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Cache Store</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $cacheStore }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Queue Driver</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $queueDriver }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Database --}}
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-xs uppercase tracking-wide text-slate-500 mb-2">Database</h2>
                <dl class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Name</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $dbName }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">User</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $dbUser }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Host</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $dbHost }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Version</dt>
                        <dd class="font-mono text-[11px] text-slate-800">
                            {{ $dbVersion ?? 'Unknown' }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Server --}}
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-xs uppercase tracking-wide text-slate-500 mb-2">Server</h2>
                <dl class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">OS</dt>
                        <dd class="font-mono text-[11px] text-slate-800 text-right">
                            {{ $serverOs }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">PHP SAPI</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $phpSapi }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Timezone</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $timezone }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Memory limit</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $memoryLimit }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Upload max</dt>
                        <dd class="font-mono text-xs text-slate-800">{{ $uploadMax }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Git --}}
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-xs uppercase tracking-wide text-slate-500 mb-2">Git</h2>
                <dl class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Branch</dt>
                        <dd class="font-mono text-xs text-slate-800">
                            {{ $gitBranch ?? 'N/A' }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Commit</dt>
                        <dd class="font-mono text-xs text-slate-800">
                            {{ $gitCommit ?? 'N/A' }}
                        </dd>
                    </div>
                </dl>
                <p class="mt-2 text-[11px] text-slate-400">
                    Git info requires the application to be running from a git checkout with CLI access.
                </p>
            </div>
        </div>
    </div>
@endsection

