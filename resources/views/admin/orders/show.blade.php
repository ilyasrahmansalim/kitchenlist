@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
    <header class="admin-page-header">
        <div>
            <p class="admin-page-header__eyebrow">Pesanan masuk</p>
            <h1>Detail pesanan</h1>
        </div>
        <div class="admin-page-header__actions">
            <a class="btn btn-outline" href="{{ route('admin.orders.index') }}">Kembali ke daftar pesanan</a>
        </div>
    </header>

    <section class="admin-panel admin-order-page-detail" aria-label="Detail pesanan {{ $order->order_code }}">
        <div class="admin-order-dialog__header">
            <div>
                <p class="admin-page-header__eyebrow">Kode pesanan</p>
                <h2>{{ $order->order_code }}</h2>
                <time class="muted" datetime="{{ $order->created_at->toIso8601String() }}">
                    {{ $order->created_at->format('d/m/Y, H:i') }}
                </time>
            </div>
            <span class="badge admin-order-status admin-order-status--{{ $order->status }}">
                {{ $order->status_label }}
            </span>
        </div>
        @include('admin.orders._detail', ['order' => $order, 'statuses' => $statuses])
    </section>
@endsection
