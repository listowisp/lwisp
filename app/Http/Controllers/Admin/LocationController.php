<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class LocationController extends Controller
{
    /**
     * List locations (v0.1).
     */
    public function index()
    {
        $locations = Location::orderBy('label')
            ->limit(50)
            ->get();

        return view('admin.locations.index', [
            'pageTitle' => 'Locations',
            'title'     => 'LISTOWISP Admin',
            'locations' => $locations,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.locations.create', [
            'pageTitle' => 'Create Location',
            'title'     => 'LISTOWISP Admin',
        ]);
    }

    /**
     * Persist new location.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'label'         => ['required', 'string', 'max:160'],
            'type'          => ['nullable', 'string', 'max:32'],
            'address_line1' => ['nullable', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city'          => ['nullable', 'string', 'max:255'],
            'region'        => ['nullable', 'string', 'max:255'],
            'postal_code'   => ['nullable', 'string', 'max:255'],
            'country'       => ['nullable', 'string', 'max:2'],
            'latitude'      => ['nullable', 'numeric'],
            'longitude'     => ['nullable', 'numeric'],
        ]);

        // TODO: replace this with real tenant context later
        $data['tenant_id'] = 1;

        $location = Location::create($data);

        ActivityLogger::log('location.created', $request->user(), [
            'location_id' => $location->id,
            'label'       => $location->label,
            'tenant_id'   => $location->tenant_id,
        ], $request, 201);

        return redirect()
            ->route('admin.locations.index')
            ->with('status', 'Location created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Location $location)
    {
        return view('admin.locations.edit', [
            'pageTitle' => 'Edit Location',
            'title'     => 'LISTOWISP Admin',
            'location'  => $location,
        ]);
    }

    /**
     * Update an existing location.
     */
    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'label'         => ['required', 'string', 'max:160'],
            'type'          => ['nullable', 'string', 'max:32'],
            'address_line1' => ['nullable', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city'          => ['nullable', 'string', 'max:255'],
            'region'        => ['nullable', 'string', 'max:255'],
            'postal_code'   => ['nullable', 'string', 'max:255'],
            'country'       => ['nullable', 'string', 'max:2'],
            'latitude'      => ['nullable', 'numeric'],
            'longitude'     => ['nullable', 'numeric'],
        ]);

        $location->update($data);

        ActivityLogger::log('location.updated', $request->user(), [
            'location_id' => $location->id,
            'label'       => $location->label,
            'tenant_id'   => $location->tenant_id,
        ], $request, 200);

        return redirect()
            ->route('admin.locations.index')
            ->with('status', 'Location updated successfully.');
    }

        /**
     * Delete an existing location.
     */
    public function destroy(Request $request, Location $location)
    {
        $label     = $location->label;
        $locationId = $location->id;
        $tenantId  = $location->tenant_id;

        try {
            $location->delete();

            ActivityLogger::log('location.deleted', $request->user(), [
                'location_id' => $locationId,
                'label'       => $label,
                'tenant_id'   => $tenantId,
            ], $request, 200);

            return redirect()
                ->route('admin.locations.index')
                ->with('status', 'Location deleted successfully.');
        } catch (QueryException $e) {
            // Likely foreign key constraint (e.g. sites referencing this location)
            ActivityLogger::log('location.delete_failed', $request->user(), [
                'location_id' => $locationId,
                'label'       => $label,
                'tenant_id'   => $tenantId,
                'error'       => $e->getMessage(),
            ], $request, 409);

            return redirect()
                ->route('admin.locations.index')
                ->with('status', 'Unable to delete location. It may be in use by other records.');
        }
    }

}

