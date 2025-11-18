@extends('layouts.portal')

@section('content')
    <div class="space-y-4">
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
            <h1 class="text-lg font-semibold text-slate-900 mb-1">
                Welcome, {{ auth()->user()->name ?? 'User' }}
            </h1>
            <p class="text-sm text-slate-500">
                This is the LISTOWISP portal dashboard. From here, you’ll eventually see your services,
                invoices, and notifications.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="text-xs font-semibold text-slate-500 mb-1">Account</div>
                <p class="text-sm text-slate-600">
                    Profile details, contact info, change password (coming soon).
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="text-xs font-semibold text-slate-500 mb-1">Services</div>
                <p class="text-sm text-slate-600">
                    View and manage your LISTOWISP services and subscriptions.
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div class="text-xs font-semibold text-slate-500 mb-1">Billing</div>
                <p class="text-sm text-slate-600">
                    Invoices, payments, and statement history will show up here.
                </p>
            </div>
        </div>
    </div>
@endsection

