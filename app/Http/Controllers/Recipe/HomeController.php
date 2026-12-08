<?php

namespace App\Http\Controllers\Recipe;

use App\Http\Controllers\Controller;
use App\Models\Recipe;

/**
 * Milik Farhan.
 */
class HomeController extends Controller
{
    public function index()
    {
        $featuredRecipes = Recipe::published()
            ->latest()
            ->take(4)
            ->get();

        $moreRecipes = Recipe::published()
            ->whereNotIn('id', $featuredRecipes->modelKeys())
            ->latest()
            ->take(8)
            ->get();

        $categoryEmojis = [
            'Berkuah' => '🍲',
            'Dessert' => '🍰',
            'Minuman' => '🥤',
            'Ringan' => '🥪',
            'Tradisional' => '🥘',
            'Utama' => '🍛',
        ];

        $categories = Recipe::published()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->map(static fn (string $category): array => [
                'label' => $category,
                'value' => $category,
                'emoji' => $categoryEmojis[$category] ?? '🍽️',
            ]);

        return view('home', compact(
            'featuredRecipes',
            'moreRecipes',
            'categories'
        ));
    }
}
