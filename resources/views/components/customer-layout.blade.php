<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Digiz Coffee & Eatery' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --color-primary: #3B2F2F;
            --color-accent: #F4A024;
            --color-background: #FAF8F5;
            --color-text: #1E1E1E;
            --color-success: #4CAF50;
        }

        body {
            background-color: var(--color-background);
            color: var(--color-text);
        }
    </style>
</head>

<body class="antialiased">
    <div x-data="cartManager()" @add-to-cart.window="addToCart($event.detail)"
        @cart-updated.window="updateCartState($event.detail)" @toggle-cart.window="cartOpen = !cartOpen">

        <!-- Header Component -->
        <x-customer.header :tableNumber="$tableNumber ?? null" :cartCount="$cartCount ?? 0" />

        <!-- Main Content -->
        <main class="min-h-screen pb-4">
            {{ $slot }}
        </main>

        <!-- Success Modal -->
        <div x-cloak x-show="successModalOpen" class="fixed inset-0 z-50 flex items-center justify-center px-4">
            <!-- Overlay -->
            <div @click="successModalOpen = false" x-show="successModalOpen"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-black bg-opacity-50"></div>

            <!-- Modal Content -->
            <div x-show="successModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-90"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-90"
                class="bg-white rounded-2xl p-6 shadow-2xl w-full max-w-sm relative z-10 text-center">

                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h3 class="text-xl font-bold mb-2" style="color: var(--color-primary);">Berhasil Ditambahkan!</h3>
                <p class="text-gray-600 mb-6">Menu telah ditambahkan ke keranjang Anda.</p>

                <div class="flex flex-col gap-3">
                    <a href="{{ route('customer.cart.index') }}"
                        class="w-full py-3 rounded-xl font-semibold text-white transition-all duration-200 hover:shadow-lg"
                        style="background-color: var(--color-accent);">
                        Lihat Keranjang
                    </a>
                    <button @click="successModalOpen = false"
                        class="w-full py-3 rounded-xl font-semibold text-gray-600 hover:bg-gray-100 transition-colors">
                        Lanjut Pesan Lagi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <x-customer.bottom-nav :active="$active ?? 'menu'" :cartCount="$cartCount ?? 0" />

    <script>
        function cartManager() {
            return {
                cart: @json($cart ?? []),
                cartCount: 0,
                successModalOpen: false,
                searchQuery: '',

                init() {
                    this.calculateCart();
                },

                calculateCart() {
                    this.cartCount = Object.values(this.cart).reduce((sum, item) => sum + item.quantity, 0);
                },

                updateCartState(data) {
                    if (data.cart) this.cart = data.cart;
                    if (data.cartCount !== undefined) this.cartCount = data.cartCount;
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                addToCart(data) {
                    // data should include: id, quantity (optional), note (optional)
                    fetch('{{ route('customer.cart.add') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                menu_id: data.id,
                                quantity: data.quantity || 1,
                                note: data.note || ''
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.cart = data.cart;
                                this.calculateCart();
                                this.successModalOpen = true;
                                // Dispatch event for other components if needed
                                window.dispatchEvent(new CustomEvent('cart-updated', {
                                    detail: data
                                }));
                            }
                        });
                },

                // Other methods (updateQuantity, removeFromCart) are managed in dedicated cart page usually, 
                // but kept here if needed for global state updates via events eventually.
                // For now, this layout mainly handles the badge count and 'add' events.
            }
        }
    </script>
</body>

</html>
