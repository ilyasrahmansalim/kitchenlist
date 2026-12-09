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
        $published = Recipe::published()->latest()->get();

        $heroRecipe = $published->firstWhere('slug', 'beef-rendang') ?? $published->first();

        $highlightRecipe = $published
            ->where('id', '!=', optional($heroRecipe)->id)
            ->firstWhere('slug', 'es-pisang-ijo')
            ?? $published->firstWhere('id', '!=', optional($heroRecipe)->id)
            ?? $heroRecipe;

        $excludeIds = collect([$heroRecipe?->id, $highlightRecipe?->id])->filter()->all();

        $featuredRecipes = $published
            ->whereNotIn('id', $excludeIds)
            ->take(4)
            ->values();

        if ($featuredRecipes->count() < 4) {
            $featuredRecipes = $published->take(4)->values();
        }

        $usedIds = $featuredRecipes->pluck('id')
            ->merge($excludeIds)
            ->unique()
            ->all();

        $moreRecipes = $published
            ->whereNotIn('id', $usedIds)
            ->take(8)
            ->values();

        $categoryIcons = [
            'Berkuah' => ['icon' => 'i-soup', 'emoji' => '🍲'],
            'Main Course' => ['icon' => 'i-skewer', 'emoji' => '🥘'],
            'Tradisional' => ['icon' => 'i-skewer', 'emoji' => '🥘'],
            'Utama' => ['icon' => 'i-mortar', 'emoji' => '🍛'],
            'Breakfast' => ['icon' => 'i-mortar', 'emoji' => '🍳'],
            'Healthy Food' => ['icon' => 'i-leaf', 'emoji' => '🥗'],
            'Ringan' => ['icon' => 'i-leaf', 'emoji' => '🥪'],
            'Snacks' => ['icon' => 'i-snack', 'emoji' => '🥟'],
            'Dessert' => ['icon' => 'i-cake', 'emoji' => '🍰'],
            'Drinks' => ['icon' => 'i-cup', 'emoji' => '🥤'],
            'Minuman' => ['icon' => 'i-cup', 'emoji' => '🥤'],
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
                'icon' => $categoryIcons[$category]['icon'] ?? 'i-plate',
                'emoji' => $categoryIcons[$category]['emoji'] ?? '🍽️',
            ]);

        return view('home', compact(
            'heroRecipe',
            'highlightRecipe',
            'featuredRecipes',
            'moreRecipes',
            'categories'
        ));
    }
}
