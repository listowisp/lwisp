
@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        {{-- Flash message --}}
        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

	<div class="flex items-center justify-between">
       <div>
            <h1 class="lw-page-title">
                Locations
            </h1>
            <p class="lw-page-subtitle">
                v0.1 – listing first 50 locations from the database.
            </p>
        </div>
            @can('locations.create')
                <a href="{{ route('admin.locations.create') }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-orange-500 text-white text-xs font-medium hover:bg-orange-600">
                    Add Location
                </a>
            @endcan
        </div>

        {{-- existing table stays unchanged --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <table class="min-w-full text-sm">
                {{-- keep thead/tbody we already fixed to use label/type/etc --}}
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2 text-left lw-table-head">ID</th>
                        <th class="px-4 py-2 text-left lw-table-head">Label</th>
                        <th class="px-4 py-2 text-left lw-table-head">Type</th>
                        <th class="px-4 py-2 text-left lw-table-head">City / Region</th>
                        <th class="px-4 py-2 text-left lw-table-head">Created</th>
                        <th class="px-4 py-2 text-left lw-table-head">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($locations as $location)
                        <tr>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $location->id }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $location->label }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $location->type ?? '-' }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ trim(($location->city ?? '') . ' / ' . ($location->region ?? ''), ' /') ?: '-' }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell text-slate-500">
                                {{ optional($location->created_at)->format('Y-m-d H:i') ?? '-' }}
			    </td>

<td class="px-4 py-2 text-sm text-right space-x-2">
    @can('locations.update')
        <a href="{{ route('admin.locations.edit', $location) }}"
           class="inline-flex items-center text-[11px] font-medium text-slate-600 hover:text-slate-900">
            Edit
        </a>
    @endcan

    @can('locations.delete')
        <form method="POST"
              action="{{ route('admin.locations.destroy', $location) }}"
              class="inline-block"
              onsubmit="return confirm('Are you sure you want to delete this location? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center text-[11px] font-medium text-red-600 hover:text-red-800">
                Delete
            </button>
        </form>
    @endcan
</td>


                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">
                                No locations found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

