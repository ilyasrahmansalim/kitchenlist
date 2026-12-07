<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

/** Loader data Zizah: database/seeders/data/ingredients.php (idempotent). */
class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $rows = require database_path('seeders/data/ingredients.php');

        foreach ($rows as $row) {
            Ingredient::updateOrCreate(
                ['name' => $row['name']],
                [
                    'category' => $row['category'] ?? null,
                    'unit' => $row['unit'],
                    'price' => $row['price'],
                    'stock' => $row['stock'] ?? 100,
                    'image' => $row['image'] ?? null,
                    'is_active' => $row['is_active'] ?? true,
                ]
            );
        }

        $this->command?->info(count($rows).' bahan disinkronkan.');
    }
}
