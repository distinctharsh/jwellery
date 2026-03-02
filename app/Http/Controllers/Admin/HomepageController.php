<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BestSeller;
use App\Models\HeroSlide;
use App\Models\HomepageCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $categories = config('harsh.best_seller_categories');

        return view('admin', [
            'hero' => HeroSlide::first(),
            'categories' => HomepageCategory::orderBy('sort_order')->get(),
            'bestSellers' => BestSeller::orderBy('sort_order')->get(),
            'payload' => $this->payload(),
            'bestSellerCategories' => $categories,
        ]);
    }

    public function updateHero(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'primary_cta_text' => ['nullable', 'string', 'max:60'],
            'primary_cta_url' => ['nullable', 'string', 'max:255'],
            'secondary_cta_text' => ['nullable', 'string', 'max:60'],
            'secondary_cta_url' => ['nullable', 'string', 'max:255'],
            'background_image' => ['nullable', 'string', 'max:255'],
            'supporting_image' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:255'],
        ]);

        $hero = HeroSlide::first();
        $hero ? $hero->update($data) : HeroSlide::create($data);

        return back()->with('status', 'Hero banner updated.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        HomepageCategory::create($data);

        return back()->with('status', 'Category created.');
    }

    public function updateCategory(Request $request, HomepageCategory $category): RedirectResponse
    {
        $category->update($this->validateCategory($request));

        return back()->with('status', 'Category updated.');
    }

    public function destroyCategory(HomepageCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('status', 'Category deleted.');
    }

    public function storeBestSeller(Request $request): RedirectResponse
    {
        $data = $this->validateBestSeller($request);
        BestSeller::create($data);

        return back()->with('status', 'Best seller created.');
    }

    public function updateBestSeller(Request $request, BestSeller $bestSeller): RedirectResponse
    {
        $bestSeller->update($this->validateBestSeller($request));

        return back()->with('status', 'Best seller updated.');
    }

    public function destroyBestSeller(BestSeller $bestSeller): RedirectResponse
    {
        $bestSeller->delete();

        return back()->with('status', 'Best seller deleted.');
    }

    private function validateCategory(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'image_path' => ['required', 'string', 'max:255'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function validateBestSeller(Request $request): array
    {
        $categoryKeys = implode(',', array_keys(config('harsh.best_seller_categories')));

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'price_inr' => ['nullable', 'numeric', 'min:0'],
            'badge' => ['nullable', 'string', 'max:60'],
            'category' => ['required', 'string', 'in:' . $categoryKeys],
            'image_path' => ['required', 'string', 'max:255'],
            'product_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function payload(): array
    {
        return [
            'hero' => HeroSlide::first(),
            'categories' => HomepageCategory::orderBy('sort_order')->get(),
            'best_sellers' => BestSeller::orderBy('sort_order')->get(),
        ];
    }
}
