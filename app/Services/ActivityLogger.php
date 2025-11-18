<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLogger
{
    public static function log(
        string $event,
        ?object $subject = null,
        ?array $properties = null,
        ?Request $request = null,
        ?int $statusCode = null
    ): ActivityLog {
        $request ??= request();
        $user = Auth::user();

        // Generate or reuse a per-request ID
        $requestId = $request?->attributes->get('request_id');
        if (!$requestId) {
            $requestId = (string) Str::uuid();
            if ($request) {
                $request->attributes->set('request_id', $requestId);
            }
        }

        return ActivityLog::create([
            'occurred_at'  => now(),
            'user_id'      => $user?->id,
            'event'        => $event,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject->id ?? null,
            'ip'           => $request?->ip(),
            'user_agent'   => $request?->userAgent(),
            'request_id'   => $requestId,
            'route'        => $request?->route()?->getName(),
            'method'       => $request?->method(),
            'status_code'  => $statusCode,
            'properties'   => $properties,
        ]);
    }
}

