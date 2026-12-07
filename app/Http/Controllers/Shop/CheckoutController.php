<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use Illuminate\Http\Request;

/**
 * Milik Ilyas. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class CheckoutController extends Controller
{
    use Stubs;

    public function create()
    {
        return $this->stub('Checkout');
    }

    public function store(Request $request)
    {
        return $this->stub('Proses checkout');
    }
}
