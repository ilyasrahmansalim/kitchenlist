@extends('layouts.app')

@section('title', 'Pembayaran Simulasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/shop.css') }}?v={{ @filemtime(public_path('css/pages/shop.css')) }}">
@endpush

@section('content')
    <section class="shop-payment" x-data="paymentSimulation(@js(route('checkout.simulate-payment', $order->order_code)))" x-init="start()">
        <div class="shop-payment__backdrop">
            <section class="shop-payment__dialog card" role="dialog" aria-modal="true" aria-labelledby="shop-payment-title">
                <span class="home-section__kicker">Pembayaran simulasi</span>
                <h1 id="shop-payment-title">Bayar dengan QRIS</h1>

                <div class="shop-payment__mock-qr" role="img" aria-label="Kode QRIS simulasi, tidak dapat dipindai">
                </div>

                <div class="shop-payment__amount">
                    <span>Total pembayaran</span>
                    <strong>@rupiah($order->total)</strong>
                </div>

                <div class="shop-payment__shipping">
                    <strong>Alamat pengiriman</strong>
                    <span>{{ $order->recipient_name }} · {{ $order->phone }}</span>
                    <span>{{ $order->shipping_address }}, {{ $order->city }}{{ $order->postal_code ? ' '.$order->postal_code : '' }}</span>
                    <small>Barang akan dikirim sesuai alamat ini setelah pesanan diproses.</small>
                </div>

                <div class="shop-payment__countdown" aria-live="polite">
                    <div class="shop-payment__countdown-label">
                        <span x-show="!error && !busy">Simulasi selesai dalam <strong x-text="remainingSeconds"></strong> detik</span>
                        <span x-show="busy && !error" x-cloak>Memastikan pembayaran simulasi…</span>
                        <span x-show="error" x-cloak>Pembayaran simulasi belum selesai</span>
                    </div>
                    <div class="shop-payment__progress" role="progressbar" aria-label="Waktu simulasi pembayaran" aria-valuemin="0" aria-valuemax="5" :aria-valuenow="remainingSeconds">
                        <span :style="'width: ' + progress + '%'"></span>
                    </div>
                    <p class="field-error" x-show="error" x-text="error" x-cloak role="alert"></p>
                </div>

                <button class="btn btn-primary btn-block" type="button" x-show="error" x-cloak @click="start()">
                    Ulangi simulasi
                </button>
                <a class="btn btn-outline btn-block" href="{{ route('orders.show', $order->order_code) }}">
                    Lihat pesanan
                </a>
            </section>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('paymentSimulation', (url) => ({
                remainingSeconds: 5,
                progress: 100,
                busy: false,
                error: '',
                timer: null,
                start() {
                    if (this.timer) window.clearInterval(this.timer);
                    this.remainingSeconds = 5;
                    this.progress = 100;
                    this.busy = false;
                    this.error = '';
                    const endsAt = Date.now() + 5000;
                    this.timer = window.setInterval(() => {
                        const remaining = Math.max(0, endsAt - Date.now());
                        this.remainingSeconds = Math.ceil(remaining / 1000);
                        this.progress = (remaining / 5000) * 100;
                        if (remaining === 0) {
                            window.clearInterval(this.timer);
                            this.timer = null;
                            this.confirmPayment();
                        }
                    }, 50);
                },
                async confirmPayment() {
                    if (this.busy) return;
                    this.busy = true;
                    try {
                        const response = await window.KL.post(url, {});
                        window.location.href = response.next_url;
                    } catch (error) {
                        this.error = error instanceof Error
                            ? error.message
                            : 'Ada kendala saat menyelesaikan simulasi. Coba lagi ya.';
                        this.busy = false;
                    }
                },
                destroy() {
                    if (this.timer) window.clearInterval(this.timer);
                },
            }));
        });
    </script>
@endpush
