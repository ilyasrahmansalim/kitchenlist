<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const STOCK_RESTORABLE_STATUSES = [
        Order::STATUS_PENDING,
        Order::STATUS_PAID,
        Order::STATUS_PROCESSING,
    ];

    public function index(): View
    {
        $orders = Order::query()
            ->with('items')
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load('items'),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);
        $orderCode = (string) $order->getAttribute('order_code');

        DB::transaction(function () use ($order, $data): void {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $currentStatus = (string) $lockedOrder->getAttribute('status');

            if ($currentStatus === Order::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini sudah dibatalkan.',
                ]);
            }

            if ($data['status'] === Order::STATUS_CANCELLED) {
                if (! \in_array($currentStatus, self::STOCK_RESTORABLE_STATUSES, true)) {
                    throw ValidationException::withMessages([
                        'status' => 'Pesanan yang sudah dikirim atau selesai tidak dapat dibatalkan.',
                    ]);
                }

                $this->restoreStock($lockedOrder);
            }

            $lockedOrder->update(['status' => $data['status']]);
        });

        $message = $data['status'] === Order::STATUS_CANCELLED
            ? 'Pesanan '.$orderCode.' dibatalkan dan stok bahan dipulihkan.'
            : 'Status pesanan '.$orderCode.' berhasil diperbarui.';

        return back()->with('status', $message);
    }

    public function destroy(Order $order): RedirectResponse
    {
        $orderCode = (string) $order->getAttribute('order_code');
        $deleted = DB::transaction(function () use ($order): bool {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $currentStatus = (string) $lockedOrder->getAttribute('status');

            if (! \in_array($currentStatus, self::STOCK_RESTORABLE_STATUSES, true)) {
                return false;
            }

            $this->restoreStock($lockedOrder);

            if (! $lockedOrder->delete()) {
                throw new \RuntimeException('Pesanan gagal dihapus.');
            }

            return true;
        });

        if (! $deleted) {
            return redirect()->route('admin.orders.index')
                ->with('error', 'Pesanan yang sudah dikirim, selesai, atau dibatalkan tidak dapat dihapus.');
        }

        return redirect()->route('admin.orders.index')
            ->with('status', 'Pesanan '.$orderCode.' berhasil dihapus dan stok bahan dipulihkan.');
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items()->lockForUpdate()->get() as $item) {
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
    }
}
