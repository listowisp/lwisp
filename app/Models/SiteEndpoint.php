<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteEndpoint extends Model
{
    protected $table = 'site_endpoints';

    protected $fillable = [
        'tenant_id',
        'site_id',
        'parent_id',
        'type',
        'name',
        'vendor',
        'model',
        'ref',
        'attributes',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(SiteEndpoint::class, 'parent_id');
    }
}

