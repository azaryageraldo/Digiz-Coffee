@props(['menu'])

<div
    class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <!-- Menu Image -->
    <div class="relative h-48 bg-gray-200 dark:bg-gray-700">
        @if (isset($menu['image']) && $menu['image'])
            <img src="{{ $menu['image'] }}" alt="{{ $menu['name'] }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
        @endif

        <!-- Status Badge -->
        @if (isset($menu['status']) && $menu['status'] === 'habis')
            <div class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                Habis
            </div>
        @else
            <div class="absolute top-2 right-2 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                Tersedia
            </div>
        @endif
    </div>

    <!-- Menu Info -->
    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1">{{ $menu['name'] ?? 'Menu Item' }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">{{ $menu['category'] ?? 'Kategori' }}</p>

        <div class="flex items-center justify-between">
            <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                Rp {{ number_format($menu['price'] ?? 0, 0, ',', '.') }}
            </span>

            @if (!isset($menu['status']) || $menu['status'] !== 'habis')
                <button type="button"
                    @click="$dispatch('add-to-cart', { id: {{ $menu['id'] ?? 0 }}, name: '{{ $menu['name'] ?? '' }}', price: {{ $menu['price'] ?? 0 }} })"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah
                </button>
            @else
                <button type="button" disabled
                    class="bg-gray-400 text-white px-4 py-2 rounded-lg font-medium cursor-not-allowed opacity-50">
                    Tidak Tersedia
                </button>
            @endif
        </div>
    </div>
</div>
