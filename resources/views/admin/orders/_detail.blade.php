@php
    $paymentMethodLabel = match ($order->payment_method) {
        'qris_simulation' => 'QRIS (simulasi)',
        'cod' => 'Bayar di tempat',
        default => ucfirst(str_replace('_', ' ', $order->payment_method)),
    };
    $canDeleteOrder = in_array($order->status, [
        \App\Models\Order::STATUS_PENDING,
        \App\Models\Order::STATUS_PAID,
        \App\Models\Order::STATUS_PROCESSING,
    ], true);
@endphp

<div class="admin-order-detail">
    <div class="admin-order-detail__grid">
        <section class="admin-order-detail__section">
            <h3>Informasi penerima</h3>
            <dl class="admin-order-detail__metadata">
                <div>
                    <dt>Nama</dt>
                    <dd>{{ $order->recipient_name }}</dd>
                </div>
                <div>
                    <dt>Nomor telepon</dt>
                    <dd>{{ $order->phone }}</dd>
                </div>
                <div>
                    <dt>Alamat</dt>
                    <dd>{{ $order->shipping_address }}</dd>
                </div>
                <div>
                    <dt>Kota / kabupaten</dt>
                    <dd>{{ $order->city }}{{ $order->postal_code ? ' · '.$order->postal_code : '' }}</dd>
                </div>
                <div>
                    <dt>Metode pembayaran</dt>
                    <dd>{{ $paymentMethodLabel }}</dd>
                </div>
                @if($order->notes)
                    <div>
                        <dt>Catatan</dt>
                        <dd>{{ $order->notes }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="admin-order-detail__section">
            <h3>Rincian belanja</h3>
            <ul class="admin-order-detail__items">
                @forelse($order->items as $item)
                    <li>
                        <div>
                            <strong>{{ $item->ingredient_name }}</strong>
                            <span>{{ $item->quantity }} {{ $item->unit }} × @rupiah($item->price)</span>
                        </div>
                        <strong>@rupiah($item->subtotal)</strong>
                    </li>
                @empty
                    <li class="muted">Tidak ada rincian bahan pada pesanan ini.</li>
                @endforelse
            </ul>

            <dl class="admin-order-detail__totals">
                <div>
                    <dt>Subtotal</dt>
                    <dd>@rupiah($order->subtotal)</dd>
                </div>
                <div>
                    <dt>Ongkos kirim</dt>
                    <dd>@rupiah($order->shipping_fee)</dd>
                </div>
                <div class="admin-order-detail__grand-total">
                    <dt>Total</dt>
                    <dd>@rupiah($order->total)</dd>
                </div>
            </dl>
        </section>
    </div>

    @if($order->status === \App\Models\Order::STATUS_CANCELLED)
        <p class="alert alert-info admin-order-cancelled-note" role="status">Pesanan ini sudah dibatalkan.</p>
    @else
        <form class="admin-order-status-form" method="POST" action="{{ route('admin.orders.status', $order) }}">
            @csrf
            @method('PATCH')
            <label class="label" for="order-status-{{ $order->id }}">Status pesanan</label>
            <div class="admin-order-status-form__controls">
                <select class="input" id="order-status-{{ $order->id }}" name="status" required>
                    @foreach($statuses as $status => $label)
                        <option
                            value="{{ $status }}"
                            @selected(old('status', $order->status) === $status)
                            @disabled($status === \App\Models\Order::STATUS_CANCELLED && ! $canDeleteOrder)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <button class="btn btn-primary" type="submit">Perbarui status</button>
            </div>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </form>

        @if($canDeleteOrder)
            <form
                class="admin-order-delete-form"
                method="POST"
                action="{{ route('admin.orders.destroy', $order) }}"
                onsubmit="return confirm('Hapus pesanan ini? Stok bahan akan dikembalikan. Pesanan yang dihapus tidak dapat dipulihkan.');"
            >
                @csrf
                @method('DELETE')
                <button class="btn btn-outline admin-order-delete-form__button" type="submit">Hapus pesanan</button>
            </form>
        @endif
    @endif
</div>
