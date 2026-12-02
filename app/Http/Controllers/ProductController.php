<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function home(): View
    {
        $featured = Product::active()
            ->where('is_featured', true)
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        $categories = Product::active()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $stats = [
            'figures' => Product::active()->count(),
            'categories' => count(Product::categories()),
            'events_tracked' => Analytic::count(),
        ];

        return view('home', compact('featured', 'categories', 'stats'));
    }

    public function index(Request $request): View
    {
        $query = Product::active();

        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category');
        $material = $request->query('material');
        $scale = $request->query('scale');
        $finish = $request->query('finish');
        $priceMin = $request->query('price_min');
        $priceMax = $request->query('price_max');
        $inStock = $request->boolean('in_stock');
        $sort = $request->query('sort', 'featured');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('material', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($material) {
            $query->where('material', $material);
        }

        if ($scale) {
            $query->where('scale', $scale);
        }

        if ($finish) {
            $query->where('finish', $finish);
        }

        if (is_numeric($priceMin)) {
            $query->where('price', '>=', (float) $priceMin);
        }

        if (is_numeric($priceMax)) {
            $query->where('price', '<=', (float) $priceMax);
        }

        if ($inStock) {
            $query->where('stock', '>', 0);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest' => $query->orderByDesc('created_at'),
            'height_desc' => $query->orderByDesc('height_cm'),
            default => $query->orderByDesc('is_featured')->orderByDesc('created_at'),
        };

        $products = $query->paginate(9)->withQueryString();

        // Track catalog view
        AnalyticsService::track(
            Analytic::KEY_CATALOG_VIEW,
            'search',
            [
                'value' => $products->total(),
                'metadata' => [
                    'page' => $products->currentPage(),
                    'sort' => $sort,
                ],
            ],
            $request,
        );

        // Track search queries (including zero-result searches!)
        if ($search !== '') {
            AnalyticsService::track(
                $products->total() > 0 ? Analytic::KEY_PRODUCT_SEARCH : Analytic::KEY_SEARCH_ZERO_RESULTS,
                'search',
                [
                    'value' => $products->total(),
                    'metadata' => [
                        'query' => $search,
                        'results_count' => $products->total(),
                    ],
                ],
                $request,
            );
        }

        // Track active filters
        $activeFilters = array_filter([
            'category' => $category,
            'material' => $material,
            'scale' => $scale,
            'finish' => $finish,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'in_stock' => $inStock ? '1' : null,
        ]);

        if (! empty($activeFilters)) {
            AnalyticsService::track(
                Analytic::KEY_FILTER_APPLIED,
                'search',
                [
                    'value' => $products->total(),
                    'metadata' => array_merge($activeFilters, ['sort' => $sort]),
                ],
                $request,
            );
        }

        // Track product impressions for visible cards (first 6 to keep DB crisp)
        foreach ($products->take(6) as $prod) {
            AnalyticsService::track(
                Analytic::KEY_PRODUCT_IMPRESSION,
                'funnel',
                [
                    'product_id' => $prod->id,
                    'metadata' => ['source' => 'catalog_list'],
                ],
                $request,
            );
        }

        return view('products.index', [
            'products' => $products,
            'categories' => Product::categories(),
            'materials' => Product::materials(),
            'scales' => Product::scales(),
            'finishes' => Product::finishes(),
            'filters' => [
                'q' => $search,
                'category' => $category,
                'material' => $material,
                'scale' => $scale,
                'finish' => $finish,
                'price_min' => $priceMin,
                'price_max' => $priceMax,
                'in_stock' => $inStock,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        if ($request->query('from')) {
            AnalyticsService::track(
                Analytic::KEY_PRODUCT_CLICK,
                'funnel',
                [
                    'product_id' => $product->id,
                    'metadata' => ['source' => $request->query('from')],
                ],
                $request,
            );
        }

        AnalyticsService::track(
            Analytic::KEY_PRODUCT_VIEW,
            'funnel',
            [
                'product_id' => $product->id,
                'value' => $product->price,
                'metadata' => [
                    'category' => $product->category,
                    'scale' => $product->scale,
                    'material' => $product->material,
                    'in_stock' => $product->stock > 0,
                ],
            ],
            $request,
        );

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category', $product->category)
                    ->orWhere('material', $product->material);
            })
            ->take(4)
            ->get();

        $productViewsCount = Analytic::where('product_id', $product->id)
            ->where('key', Analytic::KEY_PRODUCT_VIEW)
            ->count();

        return view('products.show', compact('product', 'related', 'productViewsCount'));
    }
}
