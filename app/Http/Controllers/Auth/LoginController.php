<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use Illuminate\Http\Request;

/**
 * Milik Nopal. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class LoginController extends Controller
{
    use Stubs;

    public function show()
    {
        return $this->stub('Halaman masuk');
    }

    public function store(Request $request)
    {
        return $this->stub('Proses masuk');
    }

    public function destroy(Request $request)
    {
        return $this->stub('Keluar');
    }
}
