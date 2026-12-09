<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Support\PublicUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,published,draft'],
        ]);

        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? 'all';

        $recipes = Recipe::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('category', 'like', $term);
                });
            })
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.recipes.index', compact('recipes', 'search', 'status'));
    }

    public function create(): View
    {
        $recipe = new Recipe;

        return view('admin.recipes.create', [
            'recipe' => $recipe,
            'steps' => old('steps', [['title' => '', 'body' => '', 'duration_minutes' => '']]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->recipeRules());
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['user_id'] = $request->user()->getKey();
        $data['is_published'] = $request->boolean('is_published');
        $data['steps'] = array_values($data['steps']);

        $image = $request->file('image');
        $data['image'] = $image ? PublicUploader::store($image, 'recipes') : null;
        unset($data['remove_image']);

        $recipe = Recipe::create($data);

        return redirect()
            ->route('admin.recipes.edit', $recipe)
            ->with('status', 'Resep berhasil disimpan.');
    }

    public function edit(Recipe $recipe): View
    {
        $steps = old('steps', $recipe->steps ?: [['title' => '', 'body' => '', 'duration_minutes' => '']]);

        return view('admin.recipes.edit', compact('recipe', 'steps'));
    }

    public function update(Request $request, Recipe $recipe): RedirectResponse
    {
        $data = $request->validate($this->recipeRules());
        $data['slug'] = $recipe->title === $data['title']
            ? $recipe->slug
            : $this->uniqueSlug($data['title'], $recipe);
        $data['is_published'] = $request->boolean('is_published');
        $data['steps'] = array_values($data['steps']);
        unset($data['remove_image']);

        $oldImage = $recipe->image;
        $image = $request->file('image');

        if ($image) {
            $data['image'] = PublicUploader::store($image, 'recipes');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $recipe->update($data);

        if ($oldImage !== $recipe->image) {
            PublicUploader::delete($oldImage);
        }

        return redirect()
            ->route('admin.recipes.edit', $recipe)
            ->with('status', 'Perubahan resep berhasil disimpan.');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        $image = $recipe->image;
        $recipe->delete();
        PublicUploader::delete($image);

        return redirect()
            ->route('admin.recipes.index')
            ->with('status', 'Resep berhasil dihapus.');
    }

    private function recipeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:10000'],
            'servings' => ['required', 'integer', 'min:1', 'max:255'],
            'cook_time_minutes' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
            'steps' => ['required', 'array', 'min:1', 'max:50'],
            'steps.*' => ['required', 'array:title,body,duration_minutes'],
            'steps.*.title' => ['nullable', 'string', 'max:150'],
            'steps.*.body' => ['required', 'string', 'max:5000'],
            'steps.*.duration_minutes' => ['nullable', 'integer', 'min:1', 'max:65535'],
        ];
    }

    private function uniqueSlug(string $title, ?Recipe $recipe = null): string
    {
        $base = Str::slug($title) ?: 'resep';
        $base = substr($base, 0, 170);
        $slug = $base;
        $number = 2;

        while (true) {
            $query = Recipe::query()->where('slug', $slug);

            if ($recipe) {
                $query->where('id', '<>', $recipe->getKey());
            }

            if (! $query->exists()) {
                return $slug;
            }

            $suffix = '-'.$number++;
            $slug = substr($base, 0, 170 - strlen($suffix)).$suffix;
        }
    }
}
