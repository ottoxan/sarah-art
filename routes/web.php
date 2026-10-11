<?php

use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::withCount(['artworks' => fn ($query) => $query->where('is_active', true)])
        ->orderBy('sort_order')
        ->get()
        ->map(fn (Category $c) => [
            'id' => $c->slug,
            'slug' => $c->slug,
            'name' => $c->name,
            'nameEn' => $c->name_en ?? '',
            'badge' => $c->badge ?? 'مقتنيات فاخرة',
            'image' => $c->image_url,
            'desc' => $c->description ?? '',
            'suitableFor' => $c->suitable_for ?? '',
            'artworksCount' => $c->artworks_count ?? 0,
        ]);

    $artworks = Artwork::with('category')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get()
        ->map(fn (Artwork $artwork) => [
            'id' => (string) $artwork->id,
            'name' => $artwork->name,
            'nameEn' => $artwork->name_en ?? '',
            'price' => (float) $artwork->price,
            'category' => $artwork->category?->name ?? '',
            'catId' => $artwork->category?->slug ?? 'all',
            'image' => $artwork->image_url,
            'desc' => $artwork->desc ?? '',
        ]);

    return view('welcome', compact('categories', 'artworks'));
});
