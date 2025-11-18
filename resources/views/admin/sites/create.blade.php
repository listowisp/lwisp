@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="lw-page-title">
                    Create Site
                </h1>
                <p class="lw-page-subtitle">
                    Define a new LISTOWISP site (POP, tower, data center, etc.).
                </p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4">
            <form method="POST" action="{{ route('admin.sites.store') }}" class="space-y-4">
                @include('admin.sites._form')

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('admin.sites.index') }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-600 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-orange-500 text-white text-xs font-medium hover:bg-orange-600">
                        Save Site
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

