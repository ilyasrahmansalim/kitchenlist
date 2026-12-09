<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use App\Models\Recipe;
use Illuminate\Http\Request;

/**
 * Milik Zizah. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class RecipeController extends Controller
{
    use Stubs;

    public function index()
    {
        return $this->stub('Admin: daftar resep');
    }

    public function create()
    {
        return $this->stub('Admin: tambah resep');
    }

    public function store(Request $request)
    {
        return $this->stub('Admin: simpan resep');
    }

    public function edit(Recipe $recipe)
    {
        return $this->stub('Admin: ubah resep');
    }

    public function update(Request $request, Recipe $recipe)
    {
        return $this->stub('Admin: perbarui resep');
    }

    public function destroy(Recipe $recipe)
    {
        return $this->stub('Admin: hapus resep');
    }
}
