<?php

namespace App\Http\Controllers\Recipe;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

/**
 * Milik Farhan.
 */
class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($filters['q'] ?? '');
        $category = trim($filters['category'] ?? '');

        $categories = Recipe::published()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $recipes = Recipe::published()
            ->when($category !== '', function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function ($query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('ingredients', function ($ingredients) use ($term): void {
                            $ingredients->where('ingredients.name', 'like', $term);
                        });
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('recipes.index', compact(
            'recipes',
            'categories',
            'search',
            'category'
        ));
    }

    public function show(Recipe $recipe)
    {
        abort_unless($recipe->is_published, 404);

        $recipe->load('ingredients');

        $checklistPayload = [
            'id' => $recipe->id,
            'cart_url' => route('cart.from-recipe'),
            'cook_url' => route('recipes.cook', $recipe),
            'ingredients' => $recipe->ingredients
                ->map(static fn ($ingredient): array => [
                    'id' => (int) $ingredient->id,
                    'name' => $ingredient->name,
                    'price' => $ingredient->price === null ? null : (int) $ingredient->price,
                    'quantity' => $ingredient->pivot->quantity,
                    'unit' => $ingredient->pivot->unit,
                    'buy_quantity' => max(1, (int) $ingredient->pivot->buy_quantity),
                    'note' => $ingredient->pivot->note,
                ])
                ->values()
                ->all(),
        ];

        return view('recipes.show', compact('recipe', 'checklistPayload'));
    }

    public function cook(Recipe $recipe)
    {
        abort_unless($recipe->is_published, 404);

        $recipe->load('ingredients');
        $steps = array_values($recipe->steps ?? []);
        $ingredients = $recipe->ingredients
            ->map(static fn ($ingredient): array => [
                'name' => $ingredient->name,
                'quantity' => $ingredient->pivot->quantity,
                'unit' => $ingredient->pivot->unit,
                'note' => $ingredient->pivot->note,
            ])
            ->values()
            ->all();

        return view('recipes.cook', compact('recipe', 'steps', 'ingredients'));
    }
}
