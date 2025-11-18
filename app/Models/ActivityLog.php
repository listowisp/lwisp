<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false; // we use occurred_at instead

    protected $table = 'activity_logs';

    protected $fillable = [
        'occurred_at',
        'user_id',
        'event',
        'subject_type',
        'subject_id',
        'ip',
        'user_agent',
        'request_id',
        'route',
        'method',
        'status_code',
        'properties',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'properties'  => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
