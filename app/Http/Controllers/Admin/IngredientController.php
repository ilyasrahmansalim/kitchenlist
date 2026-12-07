<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use App\Models\Ingredient;
use Illuminate\Http\Request;

/**
 * Milik Jiro. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class IngredientController extends Controller
{
    use Stubs;

    public function index()
    {
        return $this->stub('Admin: daftar bahan');
    }

    public function create()
    {
        return $this->stub('Admin: tambah bahan');
    }

    public function store(Request $request)
    {
        return $this->stub('Admin: simpan bahan');
    }

    public function edit(Ingredient $ingredient)
    {
        return $this->stub('Admin: ubah bahan');
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        return $this->stub('Admin: perbarui bahan');
    }

    public function destroy(Ingredient $ingredient)
    {
        return $this->stub('Admin: hapus bahan');
    }
}
