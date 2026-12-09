@extends('layouts.app')

@section('title', 'Keranjang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/shop.css') }}?v={{ @filemtime(public_path('css/pages/shop.css')) }}">
@endpush

@section('content')
    <section
        class="shop-cart"
        x-data='cartPage(@json($cartItems))'
        @cart-item-updated.window="setQuantity($event.detail)"
        @cart-item-removed.window="removeItem($event.detail)"
    >
        <div class="shop-cart__heading">
            <div>
                <h1 class="section-title">Keranjang belanja</h1>
                <p class="muted">Cek lagi bahan yang kamu butuhkan sebelum checkout.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('recipes.index') }}">Cari resep</a>
        </div>

        @if ($carts->isEmpty())
            <div class="card card-pad shop-cart__empty">
                <h2>Keranjangmu masih kosong</h2>
                <p class="muted">Pilih resep dan tambahkan bahan yang belum ada di rumah.</p>
                <a class="btn btn-primary" href="{{ route('recipes.index') }}">Lihat resep</a>
            </div>
        @else
            <div class="card card-pad shop-cart__empty" x-show="items.length === 0" x-cloak>
                <h2>Keranjangmu masih kosong</h2>
                <p class="muted">Pilih resep dan tambahkan bahan yang belum ada di rumah.</p>
                <a class="btn btn-primary" href="{{ route('recipes.index') }}">Lihat resep</a>
            </div>

            <div class="shop-cart__layout" x-show="items.length > 0">
                <div class="shop-cart__items" aria-label="Daftar bahan di keranjang">
                    @foreach ($carts as $cart)
                        <article
                            class="card shop-cart__item"
                            x-data="cartItem({ id: {{ (int) $cart->id }}, price: {{ (int) $cart->ingredient->price }}, quantity: {{ (int) $cart->quantity }}, updateUrl: @js(route('cart.update', $cart)), deleteUrl: @js(route('cart.destroy', $cart)) })"
                        >
                            <img
                                class="shop-cart__image"
                                src="{{ $cart->ingredient->image_url }}"
                                alt="{{ $cart->ingredient->name }}"
                                width="88"
                                height="88"
                                loading="lazy"
                                decoding="async"
                            >

                            <div class="shop-cart__details">
                                <h2 class="shop-cart__name">{{ $cart->ingredient->name }}</h2>
                                <p class="muted shop-cart__unit">{{ $cart->ingredient->unit }} · @rupiah($cart->ingredient->price)</p>
                                <p class="shop-cart__subtotal" x-text="formatRupiah(price * quantity)"></p>
                            </div>

                            <div class="shop-cart__actions">
                                <label class="sr-only" for="quantity-{{ $cart->id }}">Jumlah {{ $cart->ingredient->name }}</label>
                                <input
                                    class="input shop-cart__quantity"
                                    id="quantity-{{ $cart->id }}"
                                    type="number"
                                    min="1"
                                    max="65535"
                                    step="1"
                                    x-model.number="quantity"
                                    @keydown.enter.prevent="update()"
                                    :disabled="busy"
                                >
                                <button class="btn btn-outline" type="button" @click="update()" :disabled="busy">
                                    Simpan
                                </button>
                                <button class="btn btn-text shop-cart__remove" type="button" @click="remove()" :disabled="busy">
                                    Hapus
                                </button>
                            </div>

                            <p class="field-error shop-cart__error" x-show="error" x-text="error" x-cloak></p>
                        </article>
                    @endforeach
                </div>

                <aside class="card card-pad shop-cart__summary" aria-label="Ringkasan keranjang">
                    <h2>Ringkasan belanja</h2>
                    <div class="shop-cart__summary-line">
                        <span>Subtotal</span>
                        <strong x-text="formatRupiah(total)"></strong>
                    </div>
                    <p class="muted shop-cart__summary-note">Ongkos kirim dihitung saat checkout.</p>
                    <a
                        class="btn btn-primary btn-block"
                        href="{{ route('checkout.create', $returnRecipeId ? ['return_recipe_id' => $returnRecipeId] : []) }}"
                    >Lanjut checkout</a>
                </aside>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cartPage', (items) => ({
                items,
                get total() {
                    return this.items.reduce((sum, item) => sum + item.price * item.quantity, 0);
                },
                setQuantity(detail) {
                    const item = this.items.find((entry) => entry.id === detail.id);
                    if (item) item.quantity = detail.quantity;
                },
                removeItem(id) {
                    this.items = this.items.filter((item) => item.id !== id);
                },
                formatRupiah(amount) {
                    return 'Rp ' + amount.toLocaleString('id-ID');
                },
            }));

            Alpine.data('cartItem', (config) => ({
                quantity: config.quantity,
                savedQuantity: config.quantity,
                price: config.price,
                busy: false,
                error: '',
                async update() {
                    if (this.busy) return;
                    this.busy = true;
                    this.error = '';
                    try {
                        const response = await window.KL.post(
                            config.updateUrl,
                            { quantity: Number(this.quantity) },
                            'PATCH'
                        );
                        this.quantity = Number(this.quantity);
                        this.savedQuantity = this.quantity;
                        Alpine.store('cart').count = response.cart_count;
                        this.$dispatch('cart-item-updated', {
                            id: config.id,
                            quantity: this.quantity,
                        });
                    } catch (error) {
                        this.quantity = this.savedQuantity;
                        this.error = error.message;
                    } finally {
                        this.busy = false;
                    }
                },
                async remove() {
                    if (this.busy) return;
                    this.busy = true;
                    this.error = '';
                    try {
                        const response = await window.KL.post(config.deleteUrl, {}, 'DELETE');
                        Alpine.store('cart').count = response.cart_count;
                        this.$dispatch('cart-item-removed', config.id);
                        this.$el.remove();
                    } catch (error) {
                        this.error = error.message;
                        this.busy = false;
                    }
                },
            }));
        });
    </script>
@endpush
