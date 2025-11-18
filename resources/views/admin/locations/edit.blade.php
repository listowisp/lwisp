@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-lg font-semibold text-slate-900">
                    Edit Location
                </h1>
                <p class="text-sm text-slate-500">
                    Updating: <span class="font-mono text-xs">{{ $location->label }}</span>
                </p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4">
            <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="space-y-4">
                @method('PUT')
                @include('admin.locations._form')

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('admin.locations.index') }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-600 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-orange-500 text-white text-xs font-medium hover:bg-orange-600">
                        Update Location
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

