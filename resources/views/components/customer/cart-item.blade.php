@props(['item'])

<div class="flex items-center gap-4 py-4 border-b border-gray-200 dark:border-gray-700">
    <!-- Item Image -->
    <div class="w-20 h-20 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden flex-shrink-0">
        @if (isset($item['image']) && $item['image'])
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
        @endif
    </div>

    <!-- Item Info -->
    <div class="flex-1">
        <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ $item['name'] ?? 'Menu Item' }}</h4>
        <p class="text-sm text-gray-500 dark:text-gray-400">Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</p>
    </div>

    <!-- Quantity Controls -->
    <div class="flex items-center gap-3">
        <button type="button" @click="$dispatch('decrease-quantity', { id: {{ $item['id'] ?? 0 }} })"
            class="w-8 h-8 flex items-center justify-center bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 rounded-full transition-colors">
            <svg class="w-4 h-4 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
            </svg>
        </button>

        <span
            class="w-12 text-center font-semibold text-gray-900 dark:text-gray-100">{{ $item['quantity'] ?? 1 }}</span>

        <button type="button" @click="$dispatch('increase-quantity', { id: {{ $item['id'] ?? 0 }} })"
            class="w-8 h-8 flex items-center justify-center bg-blue-600 hover:bg-blue-700 rounded-full transition-colors">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                </path>
            </svg>
        </button>
    </div>

    <!-- Subtotal & Remove -->
    <div class="flex items-center gap-4">
        <span class="font-bold text-gray-900 dark:text-gray-100 w-24 text-right">
            Rp {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}
        </span>

        <button type="button" @click="$dispatch('remove-from-cart', { id: {{ $item['id'] ?? 0 }} })"
            class="text-red-500 hover:text-red-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                </path>
            </svg>
        </button>
    </div>
</div>
