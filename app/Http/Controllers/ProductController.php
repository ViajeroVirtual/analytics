<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Models\Analytic;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const SORT_OPTIONS = [
        'relevance' => 'Relevancia',
        'price_asc' => 'Precio: menor a mayor',
        'price_desc' => 'Precio: mayor a menor',
        'newest' => 'Novedades',
        'name' => 'Nombre A-Z',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string', 'max:100'],
            'steels' => ['nullable', 'array'],
            'steels.*' => ['string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORT_OPTIONS))],
        ]);

        $query = Product::active()
            ->search($filters['q'] ?? null)
            ->when($filters['categories'] ?? null, fn ($query, $categories) => $query->whereIn('category', $categories))
            ->when($filters['steels'] ?? null, fn ($query, $steels) => $query->whereIn('steel', $steels))
            ->when($filters['min_price'] ?? null, fn ($query, $minPrice) => $query->where('price', '>=', $minPrice))
            ->when($filters['max_price'] ?? null, fn ($query, $maxPrice) => $query->where('price', '<=', $maxPrice))
            ->when($filters['in_stock'] ?? false, fn ($query) => $query->where('stock', '>', 0));

        match ($filters['sort'] ?? 'relevance') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->orderByDesc('id'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->orderBy('name'),
        };

        $products = $query->paginate(9)->withQueryString();

        $this->recordCatalogVisit($filters, $products->total());

        return view('pages.catalog', [
            'products' => $products,
            'filters' => $filters,
            'sortOptions' => self::SORT_OPTIONS,
            'categories' => Product::active()->selectRaw('category, count(*) as products_count')->groupBy('category')->orderBy('category')->pluck('products_count', 'category'),
            'steels' => Product::active()->selectRaw('steel, count(*) as products_count')->groupBy('steel')->orderBy('steel')->pluck('products_count', 'steel'),
            'hasActiveFilters' => collect($filters)->except('sort')->filter(fn ($value) => filled($value))->isNotEmpty(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        Analytic::record(AnalyticEvent::ProductView, $product);

        $relatedProducts = Product::active()
            ->where('category', $product->category)
            ->whereKeyNot($product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('pages.product', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function recordCatalogVisit(array $filters, int $resultsCount): void
    {
        if (filled($filters['q'] ?? null)) {
            Analytic::record(AnalyticEvent::CatalogSearch, meta: ['term' => $filters['q'], 'results' => $resultsCount]);

            return;
        }

        $appliedFilters = collect($filters)->except(['q', 'sort'])->filter(fn ($value) => filled($value));

        if ($appliedFilters->isNotEmpty()) {
            Analytic::record(AnalyticEvent::CatalogFilter, meta: [...$appliedFilters->all(), 'results' => $resultsCount]);

            return;
        }

        Analytic::record(AnalyticEvent::CatalogView);
    }
}
