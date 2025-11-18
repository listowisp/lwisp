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
                    Sites
                </h1>
                <p class="lw-page-subtitle">
                    v0.1 – first 50 sites for tenant #1, linked to Locations.
                </p>
            </div>
            @can('sites.create')
                <a href="{{ route('admin.sites.create') }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-orange-500 text-white text-xs font-medium hover:bg-orange-600">
                    Add Site
                </a>
            @endcan
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2 text-left lw-table-head">ID</th>
                        <th class="px-4 py-2 text-left lw-table-head">Name</th>
                        <th class="px-4 py-2 text-left lw-table-head">Code</th>
                        <th class="px-4 py-2 text-left lw-table-head">Location</th>
                        <th class="px-4 py-2 text-left lw-table-head">Kind</th>
                        <th class="px-4 py-2 text-left lw-table-head">Created</th>
                        <th class="px-4 py-2 text-left lw-table-head">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sites as $site)
                        <tr>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $site->id }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $site->name }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell font-mono text-xs">
                                {{ $site->code }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $site->location?->label ?? '—' }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell">
                                {{ $site->kind ?? '—' }}
                            </td>
                            <td class="px-4 py-2 lw-table-cell text-slate-500">
                                {{ optional($site->created_at)->format('Y-m-d H:i') ?? '—' }}
                            </td>
                            <td class="px-4 py-2 text-xs text-right space-x-2">
                                @can('sites.update')
                                    <a href="{{ route('admin.sites.edit', $site) }}"
                                       class="inline-flex items-center text-[11px] font-medium text-slate-600 hover:text-slate-900">
                                        Edit
                                    </a>
                                @endcan

                                @can('sites.delete')
                                    <form method="POST"
                                          action="{{ route('admin.sites.destroy', $site) }}"
                                          class="inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this site? This cannot be undone.');">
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
                            <td colspan="7" class="px-4 py-6 text-center text-xs text-slate-500">
                                No sites found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

