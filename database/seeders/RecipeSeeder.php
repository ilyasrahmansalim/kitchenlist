<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/** Loader data Zizah: database/seeders/data/recipes/*.php (idempotent). */
class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(database_path('seeders/data/recipes/*.php')) ?: [];
        sort($files);

        $ingredientIds = Ingredient::pluck('id', 'name');
        $authorId = User::where('role', User::ROLE_ADMIN)->value('id');

        foreach ($files as $file) {
            $data = require $file;
            $name = basename($file);

            $sync = [];
            foreach ($data['ingredients'] ?? [] as $i => $row) {
                $id = $ingredientIds[$row['ingredient']] ?? null;
                if (! $id) {
                    throw new RuntimeException("[{$name}] Bahan \"{$row['ingredient']}\" belum ada di data/ingredients.php");
                }
                $sync[$id] = [
                    'quantity' => $row['quantity'],
                    'unit' => $row['unit'],
                    'buy_quantity' => $row['buy_quantity'] ?? 1,
                    'note' => $row['note'] ?? null,
                    'sort_order' => $i + 1,
                ];
            }

            $recipe = Recipe::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $authorId,
                    'title' => $data['title'],
                    'category' => $data['category'] ?? null,
                    'description' => $data['description'] ?? null,
                    'image' => $data['image'] ?? null,
                    'servings' => $data['servings'] ?? 2,
                    'cook_time_minutes' => $data['cook_time_minutes'] ?? null,
                    'steps' => $data['steps'] ?? [],
                    'is_published' => $data['is_published'] ?? true,
                ]
            );

            $recipe->ingredients()->sync($sync);
        }

        $this->command?->info(count($files).' resep disinkronkan.');
    }
}
