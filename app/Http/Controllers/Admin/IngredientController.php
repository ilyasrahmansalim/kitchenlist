<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Support\PublicUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        $ingredients = Ingredient::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->when($filters['category'] ?? null, function ($query, $category) {
                $query->where('category', $category);
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.ingredients.index', [
            'ingredients' => $ingredients,
            'categories' => $this->categoryOptions(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.ingredients.create', [
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->validationRules());

        if ($request->hasFile('image')) {
            $data['image'] = PublicUploader::store($request->file('image'), 'ingredients');
        }

        Ingredient::create($data);

        return redirect()
            ->route('admin.ingredients.index')
            ->with('status', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): View
    {
        return view('admin.ingredients.edit', [
            'ingredient' => $ingredient,
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validate($this->validationRules($ingredient));
        $oldImage = $ingredient->image;
        $hasNewImage = $request->hasFile('image');

        if ($hasNewImage) {
            $data['image'] = PublicUploader::store($request->file('image'), 'ingredients');
        }

        $ingredient->update($data);

        if ($hasNewImage) {
            PublicUploader::delete($oldImage);
        }

        return redirect()
            ->route('admin.ingredients.index')
            ->with('status', 'Data bahan baku berhasil diperbarui.');
    }

    public function updateStock(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validate([
            'adjustment' => ['required', Rule::in(['add', 'subtract'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
        ]);
        $quantity = (int) $data['quantity'];

        if ($data['adjustment'] === 'add') {
            $updated = Ingredient::query()
                ->whereKey($ingredient->getKey())
                ->where('stock', '<=', 4294967295 - $quantity)
                ->increment('stock', $quantity);

            if ($updated === 0) {
                return back()->with('error', 'Stok melebihi batas yang bisa disimpan.');
            }
        } else {
            $updated = Ingredient::query()
                ->whereKey($ingredient->getKey())
                ->where('stock', '>=', $quantity)
                ->decrement('stock', $quantity);

            if ($updated === 0) {
                return back()->with('error', 'Jumlah stok tidak cukup untuk dikurangi.');
            }
        }

        $action = $data['adjustment'] === 'add' ? 'ditambahkan' : 'dikurangi';

        return back()->with('status', "Stok {$ingredient->name} berhasil {$action}.");
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        if ($ingredient->recipeIngredients()->exists() || $ingredient->carts()->exists()) {
            return back()->with('error', 'Bahan baku ini masih dipakai di resep atau keranjang, jadi belum bisa dihapus.');
        }

        $image = $ingredient->image;
        $ingredient->delete();
        PublicUploader::delete($image);

        return redirect()
            ->route('admin.ingredients.index')
            ->with('status', 'Bahan baku berhasil dihapus.');
    }

    private function categoryOptions(): Collection
    {
        return Ingredient::query()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }

    private function validationRules(?Ingredient $ingredient = null): array
    {
        $name = Rule::unique('ingredients', 'name');
        if ($ingredient !== null) {
            $name->ignore($ingredient->getKey());
        }

        return [
            'name' => ['required', 'string', 'max:120', $name],
            'category' => ['nullable', 'string', 'max:50'],
            'unit' => ['required', 'string', 'max:30'],
            'price' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
