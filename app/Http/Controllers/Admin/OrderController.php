<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Stubs;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Milik Jiro. STUB: hapus `use Stubs;` dan isi method saat mengerjakan.
 */
class OrderController extends Controller
{
    use Stubs;

    public function index()
    {
        return $this->stub('Admin: pesanan masuk');
    }

    public function show(Order $order)
    {
        return $this->stub('Admin: detail pesanan');
    }

    public function updateStatus(Request $request, Order $order)
    {
        return $this->stub('Admin: ubah status');
    }
}
