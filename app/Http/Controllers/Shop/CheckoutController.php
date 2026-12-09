<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $filters = $request->validate([
            'return_recipe_id' => [
                'nullable',
                'integer',
                Rule::exists('recipes', 'id')->where('is_published', true),
            ],
        ]);
        $carts = $request->user()->carts()->with('ingredient')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        $subtotal = $carts->sum(
            fn (Cart $cart): int => (int) $cart->ingredient->price * (int) $cart->quantity
        );
        $shippingFee = (int) config('kitchenlist.shipping_fee');
        $total = $subtotal + $shippingFee;
        $returnRecipeId = isset($filters['return_recipe_id']) ? (int) $filters['return_recipe_id'] : null;
        $user = $request->user();

        return view('shop.checkout', compact(
            'carts',
            'subtotal',
            'shippingFee',
            'total',
            'returnRecipeId',
            'user'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:5000'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'return_recipe_id' => [
                'nullable',
                'integer',
                Rule::exists('recipes', 'id')->where('is_published', true),
            ],
        ]);
        $userId = (int) $request->user()->getKey();
        $order = DB::transaction(function () use ($data, $userId): Order {
            $cartRows = Cart::query()
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->get();

            if ($cartRows->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjangmu kosong. Tambahkan bahan sebelum checkout.',
                ]);
            }

            $lines = [];
            $subtotal = 0;

            foreach ($cartRows as $cart) {
                $ingredient = Ingredient::query()
                    ->whereKey($cart->ingredient_id)
                    ->lockForUpdate()
                    ->first();

                if (! $ingredient || ! $ingredient->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada bahan yang sudah tidak tersedia. Periksa kembali keranjangmu.',
                    ]);
                }

                $quantity = (int) $cart->quantity;
                if ($ingredient->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'stock' => 'Stok '.$ingredient->name.' tidak mencukupi. Kurangi jumlah atau pilih bahan lain.',
                    ]);
                }

                $price = (int) $ingredient->price;
                $lineSubtotal = $price * $quantity;
                $subtotal += $lineSubtotal;
                $lines[] = [
                    'ingredient' => $ingredient,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $shippingFee = (int) config('kitchenlist.shipping_fee');
            $order = Order::create([
                'order_code' => Order::generateCode(),
                'user_id' => $userId,
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'shipping_address' => $data['shipping_address'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
                'status' => Order::STATUS_PENDING,
                'payment_method' => 'qris_simulation',
            ]);

            foreach ($lines as $line) {
                $ingredient = $line['ingredient'];
                $order->items()->create([
                    'ingredient_id' => $ingredient->getKey(),
                    'ingredient_name' => $ingredient->name,
                    'unit' => $ingredient->unit,
                    'price' => $line['price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $ingredient->stock -= $line['quantity'];
                $ingredient->save();
            }

            Cart::query()->where('user_id', $userId)->delete();

            return $order;
        });

        if (! empty($data['return_recipe_id'])) {
            $request->session()->put(
                'checkout_return_recipe_'.$order->getKey(),
                (int) $data['return_recipe_id']
            );
        }

        return redirect()->route('checkout.payment', $order->order_code);
    }

    public function payment(Request $request, Order $order)
    {
        $order = $request->user()->orders()
            ->with('items')
            ->whereKey($order->getKey())
            ->firstOrFail();

        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()->route('orders.show', $order->order_code)
                ->with('status', $order->status === Order::STATUS_PAID
                    ? 'Pesanan ini sudah dibayar.'
                    : 'Pesanan ini tidak menunggu pembayaran.');
        }

        $request->session()->put('checkout_payment_started_'.$order->getKey(), microtime(true));

        return view('shop.payment', compact('order'));
    }

    public function simulatePayment(Request $request, Order $order)
    {
        $order = DB::transaction(function () use ($request, $order): Order {
            $ownedOrder = $request->user()->orders()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($ownedOrder->status === Order::STATUS_PAID) {
                return $ownedOrder;
            }

            if ($ownedOrder->status !== Order::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini tidak menunggu pembayaran.',
                ]);
            }

            $startedAt = $request->session()->get('checkout_payment_started_'.$ownedOrder->getKey());
            if (! is_numeric($startedAt) || microtime(true) - (float) $startedAt < 5) {
                throw ValidationException::withMessages([
                    'payment' => 'Tunggu sampai simulasi pembayaran selesai.',
                ]);
            }

            $ownedOrder->status = Order::STATUS_PAID;
            $ownedOrder->save();

            return $ownedOrder;
        });

        $returnRecipeId = $request->session()->pull('checkout_return_recipe_'.$order->getKey());
        $request->session()->forget('checkout_payment_started_'.$order->getKey());
        $recipe = $returnRecipeId
            ? Recipe::published()->whereKey($returnRecipeId)->first()
            : null;

        return response()->json([
            'ok' => true,
            'next_url' => $recipe
                ? route('recipes.cook', $recipe)
                : route('orders.show', $order->order_code),
        ]);
    }
}
