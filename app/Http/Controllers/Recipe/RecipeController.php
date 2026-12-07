<?php

namespace App\Http\Controllers\Recipe;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use App\Models\Recipe;
use Illuminate\Http\Request;

/**
 * Milik Farhan. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class RecipeController extends Controller
{
    use Stubs;

    public function index(Request $request)
    {
        return $this->stub('Katalog resep');
    }

    public function show(Recipe $recipe)
    {
        return $this->stub('Detail resep + checklist bahan');
    }

    public function cook(Recipe $recipe)
    {
        return $this->stub('Tutorial langkah memasak');
    }
}
