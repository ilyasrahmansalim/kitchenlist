<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Recipe;
use App\Support\Stubs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    use Stubs; // untuk method yang belum dikerjakan (index/update/destroy)

    public function index()
    {
        return $this->stub('Keranjang belanja');
    }

    /**
     * Kontrak checklist -> cart (lihat AGENTS.md 5.1).
     * Body: { recipe_id, missing_ingredient_ids: [] }
     */
    public function fromRecipe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'recipe_id' => ['required', 'integer'],
            'missing_ingredient_ids' => ['required', 'array', 'min:1'],
            'missing_ingredient_ids.*' => ['integer', 'distinct'],
        ]);

        $recipe = Recipe::published()->with('ingredients')->findOrFail($data['recipe_id']);
        $userId = $request->user()->id;

        // Hanya bahan milik resep & aktif yang diterima.
        $items = $recipe->ingredients
            ->whereIn('id', $data['missing_ingredient_ids'])
            ->where('is_active', true);

        DB::transaction(function () use ($items, $recipe, $userId) {
            foreach ($items as $ingredient) {
                $buy = max(1, (int) $ingredient->pivot->buy_quantity);

                $cart = Cart::firstOrNew([
                    'user_id' => $userId,
                    'ingredient_id' => $ingredient->id,
                ]);
                $cart->quantity = ($cart->exists ? $cart->quantity : 0) + $buy;
                $cart->recipe_id = $recipe->id;
                $cart->save();
            }
        });

        return response()->json([
            'ok' => true,
            'cart_count' => Cart::where('user_id', $userId)->count(),
            'next_url' => route('recipes.cook', $recipe),
        ]);
    }

    public function update(Request $request, Cart $cart)
    {
        return $this->stub('Ubah jumlah keranjang');
    }

    public function destroy(Cart $cart)
    {
        return $this->stub('Hapus item keranjang');
    }
}
