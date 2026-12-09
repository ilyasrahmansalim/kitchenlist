<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->latest()
            ->paginate(12);

        return view('shop.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        $order = $request->user()
            ->orders()
            ->with('items')
            ->whereKey($order->getKey())
            ->firstOrFail();

        return view('shop.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order): void {
            $ownedOrder = $request->user()
                ->orders()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($ownedOrder->status !== Order::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan hanya bisa dibatalkan sebelum pembayaran.',
                ]);
            }

            foreach ($ownedOrder->items()->lockForUpdate()->get() as $item) {
                if (! $item->ingredient_id) {
                    continue;
                }

                $ingredient = Ingredient::query()
                    ->whereKey($item->ingredient_id)
                    ->lockForUpdate()
                    ->first();

                if ($ingredient) {
                    $ingredient->increment('stock', $item->quantity);
                }
            }

            $ownedOrder->status = Order::STATUS_CANCELLED;
            $ownedOrder->save();
        });

        return redirect()->route('orders.show', $order->order_code)
            ->with('status', 'Pesanan dibatalkan dan stok bahan sudah dikembalikan.');
    }

    public function complete(Request $request, Order $order): RedirectResponse
    {
        $ownedOrder = $request->user()
            ->orders()
            ->whereKey($order->getKey())
            ->firstOrFail();

        if ($ownedOrder->status !== Order::STATUS_SHIPPED) {
            throw ValidationException::withMessages([
                'order' => 'Pesanan hanya bisa diselesaikan setelah dikirim.',
            ]);
        }

        $ownedOrder->status = Order::STATUS_COMPLETED;
        $ownedOrder->save();

        return redirect()->route('orders.show', $ownedOrder->order_code)
            ->with('status', 'Pesanan sudah ditandai selesai.');
    }
}
