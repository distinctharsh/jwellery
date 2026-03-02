<?php

namespace App\Http\Controllers;

use App\Models\BestSeller;
use App\Models\HeroSlide;
use App\Models\HomepageCategory;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $hero = HeroSlide::first();
        $categories = HomepageCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $bestSellers = BestSeller::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $bestSellerCategories = config('harsh.best_seller_categories', []);

        if (empty($bestSellerCategories)) {
            $bestSellerCategories = $bestSellers
                ->pluck('category')
                ->filter()
                ->unique()
                ->mapWithKeys(function ($category) {
                    $label = Str::of($category)
                        ->replace(['-', '_'], ' ')
                        ->title();

                    return [$category => (string) $label];
                })
                ->toArray();
        }

        return view('home', compact('hero', 'categories', 'bestSellers', 'bestSellerCategories'));
    }
}
