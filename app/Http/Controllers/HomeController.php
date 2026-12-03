<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Models\Analytic;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        Analytic::record(AnalyticEvent::HomeView);

        $featuredProducts = Product::active()->where('is_featured', true)->latest('id')->take(4)->get();

        $categories = Product::active()
            ->selectRaw('category, count(*) as products_count, min(price) as min_price')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $categoryCovers = Product::active()
            ->whereNotNull('image')
            ->orderByDesc('is_featured')
            ->get()
            ->unique('category')
            ->pluck('image', 'category');

        return view('pages.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'categoryCovers' => $categoryCovers,
            'steelsCount' => Product::active()->distinct()->count('steel'),
            'spotlightProduct' => Product::active()->where('slug', 'tanto-hielo-negro')->first() ?? $featuredProducts->first(),
        ]);
    }
}
