<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogger;
use Closure;
use Symfony\Component\HttpFoundation\Response;

class LogAdminRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next): Response
    {
        /** @var \Symfony\Component\HttpFoundation\Response $response */
        $response = $next($request);

        // Only log for authenticated users (auth middleware runs before this)
        if ($request->user()) {
            ActivityLogger::log(
                'admin.request',
                null,
                [
                    'uri'        => $request->getRequestUri(),
                    'query'      => $request->query(),
                ],
                $request,
                $response->getStatusCode()
            );
        }

        return $response;
    }
}

