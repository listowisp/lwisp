<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Site;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class SiteController extends Controller
{
    protected int $tenantId = 1; // TODO: replace with real tenant context later

    /**
     * List sites (v0.1).
     */
    public function index()
    {
        $sites = Site::with('location')
            ->where('tenant_id', $this->tenantId)
            ->orderBy('name')
            ->limit(50)
            ->get();

        return view('admin.sites.index', [
            'pageTitle' => 'Sites',
            'title'     => 'LISTOWISP Admin',
            'sites'     => $sites,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $locations = Location::where('tenant_id', $this->tenantId)
            ->orderBy('label')
            ->get();

        return view('admin.sites.create', [
            'pageTitle' => 'Create Site',
            'title'     => 'LISTOWISP Admin',
            'locations' => $locations,
        ]);
    }

    /**
     * Persist new site.
     */
    public function store(Request $request)
    {
        $tenantId = $this->tenantId;

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:160',
                Rule::unique('sites')->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'code' => [
                'required',
                'string',
                'max:64',
                Rule::unique('sites')->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'location_id'   => ['nullable', 'integer', 'exists:locations,id'],
            'kind'          => ['nullable', 'string', 'max:32'],
            'address_line1' => ['nullable', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city'          => ['nullable', 'string', 'max:255'],
            'region'        => ['nullable', 'string', 'max:255'],
            'postal_code'   => ['nullable', 'string', 'max:255'],
            'country'       => ['nullable', 'string', 'max:2'],
            'latitude'      => ['nullable', 'numeric'],
            'longitude'     => ['nullable', 'numeric'],
        ]);

        $data['tenant_id']  = $tenantId;
        $data['network_id'] = null; // until network table/model is in use

        $site = Site::create($data);

        ActivityLogger::log('site.created', $request->user(), [
            'site_id'   => $site->id,
            'name'      => $site->name,
            'code'      => $site->code,
            'tenant_id' => $site->tenant_id,
        ], $request, 201);

        return redirect()
            ->route('admin.sites.index')
            ->with('status', 'Site created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Site $site)
    {
        // Simple tenant check
        if ($site->tenant_id !== $this->tenantId) {
            abort(403);
        }

        $locations = Location::where('tenant_id', $this->tenantId)
            ->orderBy('label')
            ->get();

        return view('admin.sites.edit', [
            'pageTitle' => 'Edit Site',
            'title'     => 'LISTOWISP Admin',
            'site'      => $site,
            'locations' => $locations,
        ]);
    }

    /**
     * Update an existing site.
     */
    public function update(Request $request, Site $site)
    {
        if ($site->tenant_id !== $this->tenantId) {
            abort(403);
        }

        $tenantId = $this->tenantId;

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:160',
                Rule::unique('sites')
                    ->where(fn ($q) => $q->where('tenant_id', $tenantId))
                    ->ignore($site->id),
            ],
            'code' => [
                'required',
                'string',
                'max:64',
                Rule::unique('sites')
                    ->where(fn ($q) => $q->where('tenant_id', $tenantId))
                    ->ignore($site->id),
            ],
            'location_id'   => ['nullable', 'integer', 'exists:locations,id'],
            'kind'          => ['nullable', 'string', 'max:32'],
            'address_line1' => ['nullable', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city'          => ['nullable', 'string', 'max:255'],
            'region'        => ['nullable', 'string', 'max:255'],
            'postal_code'   => ['nullable', 'string', 'max:255'],
            'country'       => ['nullable', 'string', 'max:2'],
            'latitude'      => ['nullable', 'numeric'],
            'longitude'     => ['nullable', 'numeric'],
        ]);

        $site->update($data);

        ActivityLogger::log('site.updated', $request->user(), [
            'site_id'   => $site->id,
            'name'      => $site->name,
            'code'      => $site->code,
            'tenant_id' => $site->tenant_id,
        ], $request, 200);

        return redirect()
            ->route('admin.sites.index')
            ->with('status', 'Site updated successfully.');
    }

    /**
     * Delete an existing site.
     */
    public function destroy(Request $request, Site $site)
    {
        if ($site->tenant_id !== $this->tenantId) {
            abort(403);
        }

        $name    = $site->name;
        $code    = $site->code;
        $siteId  = $site->id;
        $tenantId = $site->tenant_id;

        try {
            $site->delete();

            ActivityLogger::log('site.deleted', $request->user(), [
                'site_id'   => $siteId,
                'name'      => $name,
                'code'      => $code,
                'tenant_id' => $tenantId,
            ], $request, 200);

            return redirect()
                ->route('admin.sites.index')
                ->with('status', 'Site deleted successfully.');
        } catch (QueryException $e) {
            ActivityLogger::log('site.delete_failed', $request->user(), [
                'site_id'   => $siteId,
                'name'      => $name,
                'code'      => $code,
                'tenant_id' => $tenantId,
                'error'     => $e->getMessage(),
            ], $request, 409);

            return redirect()
                ->route('admin.sites.index')
                ->with('status', 'Unable to delete site. It may be in use by other records.');
        }
    }
}

