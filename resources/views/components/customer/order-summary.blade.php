@props([
    'items' => [],
    'total' => 0,
])

<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">Ringkasan Pesanan</h3>

    @if (count($items) > 0)
        <!-- Order Items -->
        <div class="space-y-3 mb-6">
            @foreach ($items as $item)
                <div class="flex justify-between text-sm">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $item['name'] ?? '' }}</p>
                        <p class="text-gray-500 dark:text-gray-400">{{ $item['quantity'] ?? 1 }}x Rp
                            {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-semibold text-gray-900 dark:text-gray-100">
                        Rp {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}
                    </span>
                </div>
            @endforeach
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

        <!-- Subtotal -->
        <div class="space-y-2 mb-4">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                <span class="font-medium text-gray-900 dark:text-gray-100">Rp
                    {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">Pajak (10%)</span>
                <span class="font-medium text-gray-900 dark:text-gray-100">Rp
                    {{ number_format($total * 0.1, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

        <!-- Total -->
        <div class="flex justify-between items-center mb-6">
            <span class="text-lg font-bold text-gray-900 dark:text-gray-100">Total</span>
            <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                Rp {{ number_format($total * 1.1, 0, ',', '.') }}
            </span>
        </div>

        <!-- Checkout Button -->
        <button type="button" @click="$dispatch('checkout')"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                </path>
            </svg>
            Checkout
        </button>
    @else
        <!-- Empty Cart -->
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">Keranjang Anda kosong</p>
            <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Tambahkan menu untuk mulai memesan</p>
        </div>
    @endif
</div>
