<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticController extends Controller
{
    public function track(Request $request): JsonResponse
    {
        $allowedKeys = [
            Analytic::KEY_UI_CLICK,
            Analytic::KEY_PRODUCT_CLICK,
            Analytic::KEY_PRODUCT_SPEC_CLICK,
            Analytic::KEY_PRODUCT_TIME_ON_PAGE,
            Analytic::KEY_SCROLL_DEPTH,
            Analytic::KEY_RAGE_CLICK,
            Analytic::KEY_CATEGORY_CLICK,
            Analytic::KEY_CHECKOUT_STEP_SHIPPING,
            Analytic::KEY_CHECKOUT_STEP_PAYMENT,
            Analytic::KEY_PAGE_EXIT,
        ];

        $validated = $request->validate([
            'key' => ['required', 'string', 'in:'.implode(',', $allowedKeys)],
            'category' => ['nullable', 'string', 'max:50'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'value' => ['nullable', 'numeric'],
            'url' => ['nullable', 'string', 'max:500'],
            'metadata' => ['nullable', 'array'],
        ]);

        $category = $validated['category'] ?? match ($validated['key']) {
            Analytic::KEY_PRODUCT_CLICK,
            Analytic::KEY_CHECKOUT_STEP_SHIPPING,
            Analytic::KEY_CHECKOUT_STEP_PAYMENT => 'funnel',
            Analytic::KEY_CATEGORY_CLICK => 'search',
            Analytic::KEY_PAGE_EXIT => 'session',
            default => 'interaction',
        };

        $record = AnalyticsService::track(
            $validated['key'],
            $category,
            [
                'product_id' => $validated['product_id'] ?? null,
                'value' => $validated['value'] ?? null,
                'url' => $validated['url'] ?? $request->headers->get('referer'),
                'metadata' => $validated['metadata'] ?? null,
            ],
            $request,
        );

        return response()->json([
            'ok' => (bool) $record,
            'id' => $record?->id,
        ]);
    }

    public function simulateException(): never
    {
        throw new \RuntimeException('Error simulado de prueba para verificar el registro en el modelo Exception y el panel Filament.', 500);
    }
}
