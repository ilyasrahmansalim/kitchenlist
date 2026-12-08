@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/shop.css') }}?v={{ @filemtime(public_path('css/pages/shop.css')) }}">
@endpush

@section('content')
    <section class="shop-orders">
        <div class="shop-orders__heading">
            <div>
                <h1 class="section-title">Riwayat pesanan</h1>
                <p class="muted">Lihat status dan rincian belanjaanmu.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('recipes.index') }}">Cari resep</a>
        </div>

        @if ($orders->isEmpty())
            <div class="card card-pad shop-orders__empty">
                <svg class="icon empty-state__img" aria-hidden="true"><use href="#i-book"/></svg>
                <h2>Belum ada pesanan</h2>
                <p class="muted">Pesanan yang kamu buat akan muncul di sini.</p>
                <a class="btn btn-primary" href="{{ route('recipes.index') }}">Lihat resep</a>
            </div>
        @else
            <div class="shop-orders__list">
                @foreach ($orders as $order)
                    <article class="card shop-orders__card">
                        <div class="shop-orders__card-heading">
                            <div>
                                <span class="muted shop-orders__label">Kode pesanan</span>
                                <h2 class="shop-orders__code">
                                    <a href="{{ route('orders.show', $order->order_code) }}">{{ $order->order_code }}</a>
                                </h2>
                                <time class="muted shop-orders__date" datetime="{{ $order->created_at->toIso8601String() }}">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </time>
                            </div>
                            <span class="badge shop-order-status shop-order-status--{{ $order->status }}">
                                {{ $order->status_label }}
                            </span>
                        </div>

                        <div class="shop-orders__card-footer">
                            <p class="shop-orders__total">
                                Total <strong>@rupiah($order->total)</strong>
                            </p>
                            <a class="btn btn-outline btn-sm" href="{{ route('orders.show', $order->order_code) }}">
                                Lihat detail
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $orders->links() }}
        @endif
    </section>
@endsection
