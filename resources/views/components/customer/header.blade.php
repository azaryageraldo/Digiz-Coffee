@props([
    'tableNumber' => null,
    'cartCount' => 0,
])

<!-- Modern Customer Header with Search -->
<header class="sticky top-0 z-50 shadow-lg transition-all duration-300"
    style="background: linear-gradient(135deg, var(--color-primary) 0%, #2d2424 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Header Row -->
        <div class="flex items-center justify-between py-4 gap-4">
            <!-- Logo & Brand -->
            <a href="{{ route('customer.menu.index') }}" class="flex items-center gap-3 group flex-shrink-0">
                <!-- Logo Image with Glow Effect -->
                <div class="relative">
                    <div class="absolute inset-0 rounded-2xl blur-md opacity-50 group-hover:opacity-75 transition-opacity"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);"></div>
                    <img src="{{ asset('logo.jpg') }}" alt="Digiz Coffee Logo"
                        class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-xl object-cover ring-2 ring-white/20 transition-transform duration-300 group-hover:scale-105 group-hover:ring-white/40">
                </div>

                <!-- Brand Name -->
                <div class="hidden sm:block">
                    <h1 class="text-xl font-bold text-white leading-tight tracking-wide">DIGIZ COFFEE</h1>
                    <p class="text-sm font-semibold tracking-wider" style="color: var(--color-accent);">& EATERY</p>
                </div>
            </a>

            <!-- Search Bar (Desktop & Mobile) -->
            <div class="flex-1 max-w-md mx-4">
                <div class="relative">
                    <input type="text" x-model="searchQuery"
                        @input="$dispatch('search-menu', { query: $event.target.value })" placeholder="Cari menu..."
                        class="w-full pl-11 pr-4 py-2.5 rounded-xl border-2 border-transparent focus:border-white/30 transition-all duration-200 text-sm"
                        style="background-color: rgba(255, 255, 255, 0.1); color: white; backdrop-filter: blur(10px);"
                        onfocus="this.style.backgroundColor='rgba(255, 255, 255, 0.15)'"
                        onblur="this.style.backgroundColor='rgba(255, 255, 255, 0.1)'">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-white/70" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Right Side: Table Number & Cart -->
            <div class="flex items-center gap-3 flex-shrink-0">
                <!-- Table Number Badge (Desktop) -->
                @if (session('table_number'))
                    <div class="hidden md:flex items-center gap-2 px-4 py-2 rounded-xl backdrop-blur-sm transition-all duration-300 hover:scale-105"
                        style="background: linear-gradient(135deg, rgba(244, 160, 36, 0.2) 0%, rgba(244, 160, 36, 0.1) 100%); border: 2px solid var(--color-accent);">
                        <svg class="w-5 h-5" style="color: var(--color-accent);" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="text-sm font-bold" style="color: var(--color-accent);">Meja
                            {{ session('table_number') }}</span>
                    </div>
                @endif

            </div>
        </div>

        <!-- Mobile Table Number (shown on mobile only) -->
        @if (session('table_number'))
            <div class="md:hidden pb-3">
                <div class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg backdrop-blur-sm"
                    style="background: linear-gradient(135deg, rgba(244, 160, 36, 0.15) 0%, rgba(244, 160, 36, 0.05) 100%); border: 1px solid rgba(244, 160, 36, 0.3);">
                    <svg class="w-4 h-4" style="color: var(--color-accent);" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="text-sm font-semibold" style="color: var(--color-accent);">Meja
                        {{ session('table_number') }}</span>
                </div>
            </div>
        @endif
    </div>
</header>

<!-- Decorative Accent Line -->
<div class="h-1 shadow-sm"
    style="background: linear-gradient(90deg, transparent 0%, var(--color-accent) 50%, transparent 100%);"></div>
