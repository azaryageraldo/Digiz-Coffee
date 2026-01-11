@props([
    'categories' => [],
    'activeCategory' => null,
])

<div class="flex gap-2 overflow-x-auto pb-2">
    <button @click="$dispatch('filter-category', { category: 'all' })"
        class="px-6 py-2 rounded-full font-medium whitespace-nowrap transition-colors {{ $activeCategory === null || $activeCategory === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
        Semua
    </button>

    @foreach ($categories as $category)
        <button @click="$dispatch('filter-category', { category: '{{ $category['id'] ?? $category['name'] }}' })"
            class="px-6 py-2 rounded-full font-medium whitespace-nowrap transition-colors {{ $activeCategory == ($category['id'] ?? $category['name']) ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
            {{ $category['name'] ?? 'Kategori' }}
        </button>
    @endforeach
</div>
