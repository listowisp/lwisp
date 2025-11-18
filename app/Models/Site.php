<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    protected $table = 'sites';

    protected $fillable = [
        'tenant_id',
        'location_id',
        'network_id',
        'name',
        'code',
        'kind',
        'address_line1',
        'address_line2',
        'city',
        'region',
        'postal_code',
        'country',
        'latitude',
        'longitude',
        'created_at',
        'updated_at',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function endpoints(): HasMany
    {
        return $this->hasMany(SiteEndpoint::class);
    }

    // Optional future: network() relationship once networks table + model exist
}

