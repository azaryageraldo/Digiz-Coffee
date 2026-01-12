<x-customer-layout title="Menu">
    <div x-data="menuCatalog()" @search-menu.window="searchQuery = $event.detail.query" class="pb-4">
        <!-- Header -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8 pb-4">
            <h1 class="text-2xl sm:text-3xl font-extrabold mb-2" style="color: var(--color-primary);">Menu Kami</h1>
            <p class="text-gray-500 text-sm sm:text-base">Temukan rasa favoritmu hari ini</p>
        </div>

        <!-- Sticky Category Filter -->
        <div class="sticky top-[73px] z-40 bg-[var(--color-background)] border-b border-gray-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div x-ref="filterContainer" class="flex gap-3 overflow-x-auto no-scrollbar pb-1 scroll-smooth">
                    <button @click="setCategory(null)" x-ref="category_btn_all"
                        :class="activeCategory === null ? 'border-b-2' : ''"
                        class="px-4 py-2 text-sm font-semibold whitespace-nowrap transition-all duration-300 border-orange-500"
                        :style="activeCategory === null ? 'color: var(--color-accent);' : 'color: #6B7280;'">
                        Semua
                    </button>
                    @foreach ($categories as $category)
                        <button @click="setCategory({{ $category->id }})" x-ref="category_btn_{{ $category->id }}"
                            :class="activeCategory === {{ $category->id }} ? 'border-b-2' : ''"
                            class="px-4 py-2 text-sm font-semibold whitespace-nowrap transition-all duration-300 border-orange-500"
                            :style="activeCategory === {{ $category->id }} ? 'color: var(--color-accent);' : 'color: #6B7280;'">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Menu Grid Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            <!-- Show filtered results or all menus grouped by category -->
            <template x-if="searchQuery.length > 0">
                <div>
                    <p class="text-sm text-gray-500 mb-4">Hasil pencarian untuk "<span x-text="searchQuery"></span>"</p>
                    <template x-if="filteredMenus.length > 0">
                        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                            <template x-for="menu in filteredMenus" :key="menu.id">
                                <a :href="'/menu/' + menu.id"
                                    class="bg-white rounded-2xl overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-50 relative block">
                                    <!-- Image Container -->
                                    <div class="relative h-44 sm:h-56 overflow-hidden">
                                        <template x-if="menu.image">
                                            <img :src="'/storage/' + menu.image" :alt="menu.name"
                                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                        </template>
                                        <template x-if="!menu.image">
                                            <div class="w-full h-full bg-gray-50 flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-200" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </template>
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        </div>
                                        <div class="absolute top-3 right-3">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] sm:text-xs font-medium text-white shadow-sm backdrop-blur-md bg-green-500/90">
                                                Tersedia
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Content -->
                                    <div class="p-4 sm:p-5">
                                        <div class="min-h-[3rem] mb-2">
                                            <h3 class="font-bold text-gray-900 group-hover:text-amber-600 transition-colors line-clamp-2 leading-tight"
                                                x-text="menu.name"></h3>
                                            <p class="text-xs text-gray-400 mt-1 font-medium" x-text="menu.category">
                                            </p>
                                        </div>
                                        <div class="flex items-center justify-between pt-2">
                                            <div class="flex flex-col">
                                                <span class="text-xs text-gray-400">Harga</span>
                                                <span class="text-base sm:text-lg font-bold text-gray-900"
                                                    x-text="'Rp ' + formatPrice(menu.price)"></span>
                                            </div>
                                            <div
                                                class="w-8 h-8 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-all duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </template>
                        </div>
                    </template>
                    <template x-if="filteredMenus.length === 0">
                        <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-200">
                            <div
                                class="w-20 h-20 mx-auto mb-4 bg-orange-50 rounded-full flex items-center justify-center">
                                <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Menu Tidak Ditemukan</h3>
                            <p class="text-gray-500">Coba kata kunci lain</p>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Show all menus grouped by category when no search -->
            <template x-if="searchQuery.length === 0">
                <div>
                    @if ($menus->count() > 0)
                        @php
                            $groupedMenus = $menus->groupBy('category_id');
                        @endphp

                        @foreach ($categories as $category)
                            @if (isset($groupedMenus[$category->id]) && $groupedMenus[$category->id]->count() > 0)
                                <div x-ref="category_{{ $category->id }}" class="mb-12"
                                    data-category-id="{{ $category->id }}">
                                    <h2 class="text-xl font-bold mb-4" style="color: var(--color-primary);">
                                        {{ $category->name }}
                                    </h2>
                                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                                        @foreach ($groupedMenus[$category->id] as $menu)
                                            <a href="{{ route('customer.menu.show', $menu->id) }}"
                                                class="bg-white rounded-2xl overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-50 relative block">
                                                <!-- Image Container -->
                                                <div class="relative h-44 sm:h-56 overflow-hidden">
                                                    @if ($menu->image)
                                                        <img src="{{ Storage::url($menu->image) }}"
                                                            alt="{{ $menu->name }}"
                                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                                    @else
                                                        <div
                                                            class="w-full h-full bg-gray-50 flex items-center justify-center">
                                                            <svg class="w-12 h-12 text-gray-200" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.5"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                    <div
                                                        class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                    </div>
                                                    <!-- Available Badge -->
                                                    <div class="absolute top-3 right-3">
                                                        <span
                                                            class="px-2.5 py-1 rounded-full text-[10px] sm:text-xs font-medium text-white shadow-sm backdrop-blur-md bg-green-500/90">
                                                            Tersedia
                                                        </span>
                                                    </div>
                                                </div>
                                                <!-- Content -->
                                                <div class="p-4 sm:p-5">
                                                    <div class="min-h-[3rem] mb-2">
                                                        <h3
                                                            class="font-bold text-gray-900 group-hover:text-amber-600 transition-colors line-clamp-2 leading-tight">
                                                            {{ $menu->name }}
                                                        </h3>
                                                        <p class="text-xs text-gray-400 mt-1 font-medium">
                                                            {{ $menu->category->name }}</p>
                                                    </div>
                                                    <div class="flex items-center justify-between pt-2">
                                                        <div class="flex flex-col">
                                                            <span class="text-xs text-gray-400">Harga</span>
                                                            <span class="text-base sm:text-lg font-bold text-gray-900">
                                                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="w-8 h-8 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-all duration-300">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-200">
                            <div
                                class="w-20 h-20 mx-auto mb-4 bg-orange-50 rounded-full flex items-center justify-center">
                                <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Menu Tidak Ditemukan</h3>
                            <p class="text-gray-500">Belum ada menu tersedia</p>
                        </div>
                    @endif
                </div>
            </template>
        </div>
    </div>

    <script>
        function menuCatalog() {
            return {
                searchQuery: '',
                activeCategory: null,
                allMenus: @json($menusJson),
                observer: null,

                init() {
                    this.setupScrollObserver();
                },

                get filteredMenus() {
                    if (this.searchQuery.length === 0) return this.allMenus;

                    const query = this.searchQuery.toLowerCase();
                    return this.allMenus.filter(menu =>
                        menu.name.toLowerCase().includes(query) ||
                        menu.category.toLowerCase().includes(query)
                    );
                },

                setCategory(categoryId) {
                    this.activeCategory = categoryId;
                    if (categoryId !== null) {
                        // Scroll to category section
                        const section = this.$refs['category_' + categoryId];
                        if (section) {
                            const offset = 150; // Account for sticky header
                            const elementPosition = section.getBoundingClientRect().top;
                            const offsetPosition = elementPosition + window.pageYOffset - offset;
                            window.scrollTo({
                                top: offsetPosition,
                                behavior: 'smooth'
                            });
                        }
                    }
                },

                setupScrollObserver() {
                    if (this.searchQuery.length > 0) return;

                    const options = {
                        root: null,
                        rootMargin: '-150px 0px -50% 0px',
                        threshold: 0
                    };

                    this.observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const categoryId = parseInt(entry.target.dataset.categoryId);
                                this.activeCategory = categoryId;
                                // Auto-scroll filter to show active category
                                this.$nextTick(() => this.scrollActiveButtonIntoView());
                            }
                        });
                    }, options);

                    // Observe all category sections
                    this.$nextTick(() => {
                        document.querySelectorAll('[data-category-id]').forEach(section => {
                            this.observer.observe(section);
                        });
                    });
                },

                scrollActiveButtonIntoView() {
                    const refName = this.activeCategory === null ? 'category_btn_all' :
                        `category_btn_${this.activeCategory}`;
                    const button = this.$refs[refName];
                    const container = this.$refs.filterContainer;

                    if (button && container) {
                        const buttonRect = button.getBoundingClientRect();
                        const containerRect = container.getBoundingClientRect();

                        // Calculate scroll position to center the button
                        const scrollLeft = button.offsetLeft - (container.offsetWidth / 2) + (button.offsetWidth / 2);

                        container.scrollTo({
                            left: scrollLeft,
                            behavior: 'smooth'
                        });
                    }
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                }
            }
        }
    </script>
</x-customer-layout>
