@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto space-y-4">
        <h1 class="text-lg font-semibold text-slate-900">
            Profile
        </h1>
        <p class="text-sm text-slate-500">
            Basic profile information for your LISTOWISP account.
        </p>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 space-y-3 text-xs">
            <div>
                <div class="text-slate-500">Name</div>
                <div class="font-medium text-slate-800">
                    {{ $user->name ?? '—' }}
                </div>
            </div>
            <div>
                <div class="text-slate-500">Email</div>
                <div class="font-medium text-slate-800">
                    {{ $user->email ?? '—' }}
                </div>
            </div>
            {{-- Later: add real update form, password change, etc. --}}
        </div>
    </div>
@endsection
