<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'return_recipe_id' => [
                'nullable',
                'integer',
                Rule::exists('recipes', 'id')->where('is_published', true),
            ],
        ]);
        $carts = $request->user()->carts()->with('ingredient')->get();
        $returnRecipeId = isset($filters['return_recipe_id']) ? (int) $filters['return_recipe_id'] : null;
        $cartItems = $carts->map(fn (Cart $cart) => [
            'id' => (int) $cart->getKey(),
            'price' => (int) $cart->ingredient->price,
            'quantity' => (int) $cart->quantity,
        ])->values();

        return view('shop.cart', compact('carts', 'cartItems', 'returnRecipeId'));
    }

    /**
     * Kontrak checklist -> cart (lihat AGENTS.md 5.1).
     * Body: { recipe_id, missing_ingredient_ids: [] }
     */
    public function fromRecipe(Request $request): JsonResponse
    {
        $recipeId = $request->input('recipe_id');

        $data = $request->validate([
            'recipe_id' => ['required', 'integer', 'exists:recipes,id'],
            'missing_ingredient_ids' => ['required', 'array', 'min:1'],
            'missing_ingredient_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('recipe_ingredients', 'ingredient_id')->where('recipe_id', $recipeId),
                Rule::exists('ingredients', 'id')->where('is_active', true),
            ],
        ]);

        $recipe = Recipe::published()->with('recipeIngredients.ingredient')->findOrFail($data['recipe_id']);
        $userId = $request->user()->getKey();
        $items = $recipe->recipeIngredients->whereIn('ingredient_id', $data['missing_ingredient_ids']);

        DB::transaction(function () use ($items, $recipe, $userId) {
            foreach ($items as $recipeIngredient) {
                $buy = max(1, (int) $recipeIngredient->buy_quantity);

                $cart = Cart::firstOrNew([
                    'user_id' => $userId,
                    'ingredient_id' => $recipeIngredient->ingredient_id,
                ]);
                $cart->quantity = ($cart->exists ? $cart->quantity : 0) + $buy;
                $cart->recipe_id = $recipe->id;
                $cart->save();
            }
        });

        return response()->json([
            'ok' => true,
            'cart_count' => Cart::where('user_id', $userId)->count(),
            'next_url' => route('cart.index', ['return_recipe_id' => $recipe->id]),
        ]);
    }

    public function update(Request $request, Cart $cart): JsonResponse
    {
        $cart = $request->user()->carts()->whereKey($cart->getKey())->firstOrFail();

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:65535'],
        ]);

        $cart->update(['quantity' => $data['quantity']]);

        return response()->json([
            'ok' => true,
            'cart_count' => $request->user()->carts()->count(),
        ]);
    }

    public function destroy(Request $request, Cart $cart): JsonResponse
    {
        $cart = $request->user()->carts()->whereKey($cart->getKey())->firstOrFail();
        $cart->delete();

        return response()->json([
            'ok' => true,
            'cart_count' => $request->user()->carts()->count(),
        ]);
    }
}
