<?php

namespace App\Services;

use App\Models\Analytic;
use Illuminate\Http\Request;
use Throwable;

class AnalyticsService
{
    public static function track(
        string $key,
        string $category = 'general',
        array $options = [],
        ?Request $request = null,
    ): ?Analytic {
        try {
            $req = $request ?? (app()->bound('request') ? request() : null);
            $userAgent = $req?->userAgent() ?? '';
            $parsed = self::parseUserAgent($userAgent);

            $sessionId = $options['session_id']
                ?? ($req && $req->hasSession() ? $req->session()->getId() : null);

            return Analytic::create([
                'key' => $key,
                'category' => $category,
                'user_id' => $options['user_id'] ?? auth()->id(),
                'product_id' => $options['product_id'] ?? null,
                'order_id' => $options['order_id'] ?? null,
                'session_id' => $sessionId,
                'value' => $options['value'] ?? null,
                'url' => mb_substr((string) ($options['url'] ?? $req?->fullUrl() ?? ''), 0, 500) ?: null,
                'referrer' => mb_substr((string) ($options['referrer'] ?? $req?->headers->get('referer') ?? ''), 0, 500) ?: null,
                'ip_address' => $options['ip_address'] ?? $req?->ip(),
                'user_agent' => $userAgent ?: null,
                'device_type' => $options['device_type'] ?? $parsed['device_type'],
                'browser' => $options['browser'] ?? $parsed['browser'],
                'os' => $options['os'] ?? $parsed['os'],
                'metadata' => $options['metadata'] ?? null,
            ]);
        } catch (Throwable) {
            return null;
        }
    }

    public static function parseUserAgent(string $ua): array
    {
        $uaLower = strtolower($ua);

        $deviceType = 'desktop';
        if (str_contains($uaLower, 'ipad') || str_contains($uaLower, 'tablet')) {
            $deviceType = 'tablet';
        } elseif (str_contains($uaLower, 'mobile') || str_contains($uaLower, 'android') || str_contains($uaLower, 'iphone')) {
            $deviceType = 'mobile';
        }

        $browser = 'Other';
        if (str_contains($uaLower, 'edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($uaLower, 'chrome') && ! str_contains($uaLower, 'chromium')) {
            $browser = 'Chrome';
        } elseif (str_contains($uaLower, 'firefox')) {
            $browser = 'Firefox';
        } elseif (str_contains($uaLower, 'safari') && ! str_contains($uaLower, 'chrome')) {
            $browser = 'Safari';
        } elseif (str_contains($uaLower, 'opr/') || str_contains($uaLower, 'opera')) {
            $browser = 'Opera';
        }

        $os = 'Other';
        if (str_contains($uaLower, 'windows')) {
            $os = 'Windows';
        } elseif (str_contains($uaLower, 'mac os') || str_contains($uaLower, 'macintosh')) {
            $os = 'macOS';
        } elseif (str_contains($uaLower, 'iphone') || str_contains($uaLower, 'ipad')) {
            $os = 'iOS';
        } elseif (str_contains($uaLower, 'android')) {
            $os = 'Android';
        } elseif (str_contains($uaLower, 'linux')) {
            $os = 'Linux';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
        ];
    }
}
