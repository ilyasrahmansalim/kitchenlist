<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use Illuminate\Http\Request;

/**
 * Milik Nopal. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class ProfileController extends Controller
{
    use Stubs;

    public function edit()
    {
        return $this->stub('Profil & alamat');
    }

    public function update(Request $request)
    {
        return $this->stub('Simpan profil');
    }
}
