<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use App\Models\Order;

/**
 * Milik Ilyas. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class OrderController extends Controller
{
    use Stubs;

    public function index()
    {
        return $this->stub('Riwayat pesanan');
    }

    public function show(Order $order)
    {
        return $this->stub('Detail pesanan');
    }
}
