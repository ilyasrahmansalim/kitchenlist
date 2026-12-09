@extends('layouts.app')

@section('title', 'Detail Pesanan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/shop.css') }}?v={{ @filemtime(public_path('css/pages/shop.css')) }}">
@endpush

@section('content')
    <section class="shop-order-detail">
        <div class="shop-order-detail__heading">
            <div>
                <a class="shop-order-detail__back" href="{{ route('orders.index') }}">
                    <svg class="icon icon--small" aria-hidden="true"><use href="#i-arrow-left"/></svg>
                    Riwayat pesanan
                </a>
                <h1 class="section-title">Detail pesanan</h1>
            </div>
            <span class="badge shop-order-status shop-order-status--{{ $order->status }}">
                {{ $order->status_label }}
            </span>
        </div>

        @if ($errors->has('order'))
            <div class="alert alert-error" role="alert">{{ $errors->first('order') }}</div>
        @endif

        <div class="shop-order-detail__layout">
            <div class="shop-order-detail__main">
                <section class="card card-pad shop-order-detail__panel">
                    <div class="shop-order-detail__order-heading">
                        <div>
                            <span class="muted">Kode pesanan</span>
                            <h2>{{ $order->order_code }}</h2>
                        </div>
                        <time class="muted" datetime="{{ $order->created_at->toIso8601String() }}">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </time>
                    </div>

                    <h3 class="shop-order-detail__section-title">Bahan pesanan</h3>
                    <ul class="shop-order-detail__items">
                        @foreach ($order->items as $item)
                            <li class="shop-order-detail__item">
                                <div>
                                    <strong>{{ $item->ingredient_name }}</strong>
                                    <p class="muted">
                                        {{ $item->quantity }} {{ $item->unit }} × @rupiah($item->price)
                                    </p>
                                </div>
                                <strong>@rupiah($item->subtotal)</strong>
                            </li>
                        @endforeach
                    </ul>

                    <div class="shop-order-detail__totals">
                        <div class="shop-order-detail__total-line">
                            <span>Subtotal</span>
                            <strong>@rupiah($order->subtotal)</strong>
                        </div>
                        <div class="shop-order-detail__total-line">
                            <span>Ongkos kirim</span>
                            <strong>@rupiah($order->shipping_fee)</strong>
                        </div>
                        <div class="shop-order-detail__total-line shop-order-detail__grand-total">
                            <span>Total</span>
                            <strong>@rupiah($order->total)</strong>
                        </div>
                    </div>
                </section>

                @if ($order->status === \App\Models\Order::STATUS_PENDING)
                    <a class="btn btn-primary btn-block shop-order-detail__action" href="{{ route('checkout.payment', $order->order_code) }}">
                        Lanjutkan pembayaran simulasi
                    </a>
                    <form
                        class="shop-order-detail__action"
                        method="POST"
                        action="{{ route('orders.cancel', $order->order_code) }}"
                        onsubmit="return confirm('Batalkan pesanan ini? Stok bahan akan dikembalikan.');"
                    >
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-outline btn-block" type="submit">Batalkan pesanan</button>
                    </form>
                @elseif ($order->status === \App\Models\Order::STATUS_SHIPPED)
                    <form class="shop-order-detail__action" method="POST" action="{{ route('orders.complete', $order->order_code) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-primary btn-block" type="submit">Konfirmasi pesanan selesai</button>
                    </form>
                @endif
            </div>

            <aside class="card card-pad shop-order-detail__shipping">
                <h2>Informasi pengiriman</h2>
                <dl class="shop-order-detail__address">
                    <div>
                        <dt>Penerima</dt>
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
                        <dd>{{ $order->city }}</dd>
                    </div>
                    @if ($order->postal_code)
                        <div>
                            <dt>Kode pos</dt>
                            <dd>{{ $order->postal_code }}</dd>
                        </div>
                    @endif
                    @if ($order->notes)
                        <div>
                            <dt>Catatan</dt>
                            <dd>{{ $order->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </aside>
        </div>
    </section>
@endsection
