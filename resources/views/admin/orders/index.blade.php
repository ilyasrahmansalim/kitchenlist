@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
    <header class="admin-page-header">
        <div>
            <p class="admin-page-header__eyebrow">Kelola pesanan</p>
            <h1>Pesanan masuk</h1>
        </div>
        <div class="admin-page-header__actions">
            <p class="muted admin-orders-count">{{ $orders->total() }} pesanan</p>
            <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a>
        </div>
    </header>

    <section class="admin-panel admin-orders-panel" aria-label="Daftar pesanan">
        <div class="admin-panel__header admin-orders-panel__header">
            <h2>Daftar pesanan</h2>
            <span class="muted">Terbaru ditampilkan lebih dulu</span>
        </div>

        @if($orders->isEmpty())
            <p class="admin-empty">Belum ada pesanan masuk.</p>
        @else
            <ol class="admin-orders-list">
                @foreach($orders as $order)
                    @php($dialogId = 'admin-order-dialog-'.$order->id)
                    <li class="admin-order-card">
                        <button
                            class="admin-order-card__trigger"
                            type="button"
                            aria-haspopup="dialog"
                            aria-controls="{{ $dialogId }}"
                            data-order-dialog-open="{{ $dialogId }}"
                        >
                            <span class="admin-order-card__main">
                                <strong>{{ $order->order_code }}</strong>
                                <span>{{ $order->recipient_name }}</span>
                            </span>
                            <time class="admin-order-card__created" datetime="{{ $order->created_at->toIso8601String() }}">
                                <span>{{ $order->created_at->format('d/m/Y') }}</span>
                                <span>Pukul {{ $order->created_at->format('H:i') }}</span>
                            </time>
                            <span class="badge admin-order-status admin-order-status--{{ $order->status }}">
                                {{ $order->status_label }}
                            </span>
                            <span class="admin-order-card__total">
                                <span>Total pesanan</span>
                                <strong>@rupiah($order->total)</strong>
                            </span>
                            <span class="admin-order-card__hint">Lihat detail <span aria-hidden="true">→</span></span>
                        </button>

                        <dialog
                            class="admin-order-dialog"
                            id="{{ $dialogId }}"
                            aria-labelledby="{{ $dialogId }}-title"
                        >
                            <div class="admin-order-dialog__content">
                                <header class="admin-order-dialog__header">
                                    <div>
                                        <p class="admin-page-header__eyebrow">Detail pesanan</p>
                                        <h2 id="{{ $dialogId }}-title">{{ $order->order_code }}</h2>
                                        <time class="muted" datetime="{{ $order->created_at->toIso8601String() }}">
                                            {{ $order->created_at->format('d/m/Y, H:i') }}
                                        </time>
                                    </div>
                                    <button
                                        class="admin-order-dialog__close"
                                        type="button"
                                        data-order-dialog-close
                                        aria-label="Tutup detail pesanan"
                                    >×</button>
                                </header>
                                @include('admin.orders._detail', ['order' => $order, 'statuses' => $statuses])
                            </div>
                        </dialog>
                    </li>
                @endforeach
            </ol>

            <div class="admin-orders-pagination">
                <span class="muted">
                    {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
                </span>
                {{ $orders->links() }}
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-order-dialog-open]').forEach((button) => {
            button.addEventListener('click', () => {
                const dialog = document.getElementById(button.dataset.orderDialogOpen);
                if (dialog) dialog.showModal();
            });
        });

        document.querySelectorAll('[data-order-dialog-close]').forEach((button) => {
            button.addEventListener('click', () => {
                const dialog = button.closest('dialog');
                if (dialog) dialog.close();
            });
        });

        document.querySelectorAll('.admin-order-dialog').forEach((dialog) => {
            dialog.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    dialog.close();
                }
            });

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        });
    </script>
@endpush
