<?php

namespace App\Http\Middleware;

use App\Models\Analytic;
use App\Services\AnalyticsService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAnalyticsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && ! $request->expectsJson()
            && ! $request->is('admin*', 'livewire*', 'api/*', 'up', '_debugbar*', 'filament*')
            && $response->getStatusCode() < 400
        ) {
            if ($request->hasSession() && ! $request->session()->has('analytics_session_started')) {
                $request->session()->put('analytics_session_started', now()->toIso8601String());

                AnalyticsService::track(
                    Analytic::KEY_SESSION_START,
                    'session',
                    [
                        'metadata' => [
                            'landing_path' => '/'.ltrim($request->path(), '/'),
                            'utm_source' => $request->query('utm_source'),
                            'utm_campaign' => $request->query('utm_campaign'),
                        ],
                    ],
                    $request,
                );
            }

            AnalyticsService::track(
                Analytic::KEY_PAGE_VIEW,
                'session',
                [
                    'metadata' => [
                        'route' => $request->route()?->getName(),
                        'path' => '/'.ltrim($request->path(), '/'),
                    ],
                ],
                $request,
            );
        }

        return $response;
    }
}
