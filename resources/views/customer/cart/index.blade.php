<x-customer-layout title="Keranjang" active="cart">
    <div x-data="cartPage()" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2" style="color: var(--color-primary);">Keranjang Pesanan</h1>
            <p class="text-gray-600">Periksa kembali pesanan Anda sebelum checkout</p>
        </div>

        <!-- Cart Content -->
        <div x-show="Object.keys(cart).length > 0">
            <!-- Cart Items List -->
            <div class="space-y-4 mb-8">
                <template x-for="(item, id) in cart" :key="id">
                    <div
                        class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex gap-4 items-start relative overflow-hidden">
                        <!-- Item Image -->
                        <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden">
                            <template x-if="item.image">
                                <img :src="'/storage/' + item.image" :alt="item.name"
                                    class="w-full h-full object-cover">
                            </template>
                            <template x-if="!item.image">
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            </template>
                        </div>

                        <!-- Item Details -->
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start mb-1">
                                <div>
                                    <h3 class="font-bold text-lg" style="color: var(--color-primary);"
                                        x-text="item.name"></h3>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded"
                                        x-show="item.category" x-text="item.category"></span>
                                </div>
                                <button @click="removeFromCart(id)"
                                    class="text-gray-400 hover:text-red-500 transition-colors p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>

                            <p class="font-bold mb-2" style="color: var(--color-accent);">Rp <span
                                    x-text="formatPrice(item.price)"></span></p>

                            <!-- Notes Display -->
                            <div x-show="item.note" class="mb-3">
                                <p
                                    class="text-xs text-gray-500 italic bg-yellow-50 p-2 rounded-lg border border-yellow-100 inline-block">
                                    <span class="font-semibold">Catatan:</span> <span x-text="item.note"></span>
                                </p>
                            </div>

                            <!-- Quantity Control -->
                            <div class="flex items-center gap-3">
                                <button @click="updateQuantity(id, item.quantity - 1)"
                                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-50 active:scale-95 transition-all">
                                    -
                                </button>
                                <span class="font-semibold w-8 text-center" x-text="item.quantity"></span>
                                <button @click="updateQuantity(id, item.quantity + 1)"
                                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-50 active:scale-95 transition-all">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Summary Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky bottom-24">
                <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-bold" style="color: var(--color-primary);">Rp <span
                            x-text="formatPrice(cartTotal)"></span></span>
                </div>

                <div class="flex justify-between items-end mb-6">
                    <div>
                        <span class="block text-gray-600 text-sm">Total Pembayaran</span>
                        <div class="text-3xl font-bold" style="color: var(--color-accent);">
                            Rp <span x-text="formatPrice(cartTotal)"></span>
                        </div>
                    </div>
                </div>

                <button @click="checkout()"
                    class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition-transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2"
                    style="background-color: var(--color-accent);">
                    <span>Lanjut ke Pembayaran</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Empty State -->
        <div x-show="Object.keys(cart).length === 0"
            class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-100">
            <div class="w-32 h-32 mx-auto mb-6 bg-gray-50 rounded-full flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold mb-2" style="color: var(--color-primary);">Keranjang Kosong</h2>
            <p class="text-gray-500 mb-8">Anda belum menambahkan menu apapun.</p>
            <a href="{{ route('customer.menu.index') }}"
                class="inline-flex items-center gap-2 px-8 py-3 rounded-full font-semibold text-white shadow-lg transition-transform hover:scale-105"
                style="background-color: var(--color-accent);">
                <span>Mulai Pesan</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>

    <script>
        function cartPage() {
            return {
                cart: @json($cart ?? []),
                cartTotal: {{ $cartTotal ?? 0 }},

                updateQuantity(menuId, newQuantity) {
                    if (newQuantity < 1) newQuantity =
                        0; // 0 will trigger remove in backend if logic says so, or we can confirm

                    fetch('{{ route('customer.cart.update') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                menu_id: menuId,
                                quantity: newQuantity
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.cart = data.cart;
                                this.cartTotal = data.cartTotal;
                                // Dispatch event to update global cart badge in layout
                                // We can manually update layout state if we access it, or dispatch event
                                window.dispatchEvent(new CustomEvent('cart-updated', {
                                    detail: data
                                }));
                            }
                        });
                },

                removeFromCart(menuId) {
                    if (!confirm('Hapus item ini dari keranjang?')) return;

                    fetch('{{ route('customer.cart.remove') }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                menu_id: menuId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.cart = data.cart;
                                this.cartTotal = data.cartTotal;
                                window.dispatchEvent(new CustomEvent('cart-updated', {
                                    detail: data
                                }));
                            }
                        });
                },

                checkout() {
                    window.location.href = "{{ route('customer.checkout.index') }}";
                },

                // We can use the parent's formatPrice if available, but to be safe and avoid scope issues:
                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                }
            }
        }
    </script>
</x-customer-layout>
