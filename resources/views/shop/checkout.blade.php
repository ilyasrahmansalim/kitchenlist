@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/shop.css') }}?v={{ @filemtime(public_path('css/pages/shop.css')) }}">
@endpush

@section('content')
    <section class="shop-checkout">
        <div class="shop-checkout__heading">
            <div>
                <h1 class="section-title">Checkout</h1>
                <p class="muted">Pastikan alamat dan bahan pesananmu sudah benar.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('cart.index') }}">Kembali ke keranjang</a>
        </div>

        @if ($errors->has('cart') || $errors->has('stock'))
            <div class="alert alert-error" role="alert">
                {{ $errors->first('cart') ?: $errors->first('stock') }}
            </div>
        @endif

        <form class="shop-checkout__layout" method="POST" action="{{ route('checkout.store') }}">
            @csrf
            @if ($returnRecipeId)
                <input type="hidden" name="return_recipe_id" value="{{ old('return_recipe_id', $returnRecipeId) }}">
            @endif

            <div class="shop-checkout__main">
                <section class="card card-pad shop-checkout__panel">
                    <h2>Alamat penerima</h2>

                    <div class="form-group">
                        <label class="label" for="recipient_name">Nama penerima</label>
                        <input
                            class="input"
                            id="recipient_name"
                            name="recipient_name"
                            type="text"
                            maxlength="100"
                            autocomplete="name"
                            value="{{ old('recipient_name', $user->name) }}"
                            required
                        >
                        @error('recipient_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label class="label" for="phone">Nomor telepon</label>
                        <input
                            class="input"
                            id="phone"
                            name="phone"
                            type="tel"
                            maxlength="20"
                            autocomplete="tel"
                            value="{{ old('phone', $user->phone) }}"
                            required
                        >
                        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label class="label" for="shipping_address">Alamat lengkap</label>
                        <textarea
                            class="input"
                            id="shipping_address"
                            name="shipping_address"
                            rows="3"
                            maxlength="5000"
                            autocomplete="street-address"
                            required
                        >{{ old('shipping_address', $user->address) }}</textarea>
                        @error('shipping_address') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="shop-checkout__location">
                        <div class="form-group">
                            <label class="label" for="city">Kota / kabupaten</label>
                            <input
                                class="input"
                                id="city"
                                name="city"
                                type="text"
                                maxlength="100"
                                autocomplete="address-level2"
                                value="{{ old('city', $user->city) }}"
                                required
                            >
                            @error('city') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="form-group">
                            <label class="label" for="postal_code">Kode pos <span class="muted">(opsional)</span></label>
                            <input
                                class="input"
                                id="postal_code"
                                name="postal_code"
                                type="text"
                                maxlength="10"
                                autocomplete="postal-code"
                                value="{{ old('postal_code', $user->postal_code) }}"
                            >
                            @error('postal_code') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="form-group shop-checkout__notes">
                        <label class="label" for="notes">Catatan pesanan <span class="muted">(opsional)</span></label>
                        <textarea class="input" id="notes" name="notes" rows="2" maxlength="5000">{{ old('notes') }}</textarea>
                        @error('notes') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </section>
            </div>

            <aside class="card card-pad shop-checkout__summary" aria-label="Ringkasan pesanan">
                <h2>Ringkasan pesanan</h2>

                <ul class="shop-checkout__items">
                    @foreach ($carts as $cart)
                        <li class="shop-checkout__item">
                            <div>
                                <strong>{{ $cart->ingredient->name }}</strong>
                                <p class="muted">{{ $cart->quantity }} {{ $cart->ingredient->unit }} × @rupiah($cart->ingredient->price)</p>
                            </div>
                            <strong>@rupiah((int) $cart->ingredient->price * (int) $cart->quantity)</strong>
                        </li>
                    @endforeach
                </ul>

                <div class="shop-checkout__totals">
                    <div class="shop-checkout__total-line">
                        <span>Subtotal</span>
                        <strong>@rupiah($subtotal)</strong>
                    </div>
                    <div class="shop-checkout__total-line">
                        <span>Ongkos kirim</span>
                        <strong>@rupiah($shippingFee)</strong>
                    </div>
                    <div class="shop-checkout__total-line shop-checkout__grand-total">
                        <span>Total</span>
                        <strong>@rupiah($total)</strong>
                    </div>
                </div>

                <p class="muted shop-checkout__payment">Pembayaran ini simulasi. Tidak ada transaksi uang sungguhan.</p>
                <button class="btn btn-primary btn-block" type="submit">Lanjut ke pembayaran simulasi</button>
            </aside>
        </form>
    </section>
@endsection
