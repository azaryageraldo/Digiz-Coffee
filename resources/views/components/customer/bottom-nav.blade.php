@props([
    'active' => 'menu',
    'cartCount' => 0,
])

<!-- Modern Bottom Navigation -->
<nav class="fixed bottom-0 left-0 right-0 z-40 bg-white border-t shadow-2xl" style="border-color: rgba(59, 47, 47, 0.1);">
    <!-- Decorative Top Line -->
    <div class="h-1"
        style="background: linear-gradient(90deg, transparent 0%, var(--color-accent) 50%, transparent 100%);"></div>

    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-around py-2">
            <!-- Home / Menu Catalog -->
            <a href="{{ route('customer.menu.index') }}"
                class="flex flex-col items-center gap-1 py-2 px-6 rounded-xl transition-all duration-300 group {{ $active === 'menu' ? 'scale-110' : 'hover:scale-105' }}"
                style="{{ $active === 'menu' ? 'background: linear-gradient(135deg, rgba(244, 160, 36, 0.1) 0%, rgba(244, 160, 36, 0.05) 100%);' : '' }}">
                <!-- Icon Container -->
                <div class="relative">
                    <!-- Glow Effect for Active -->
                    @if ($active === 'menu')
                        <div class="absolute inset-0 rounded-full blur-md opacity-50"
                            style="background-color: var(--color-accent);"></div>
                    @endif

                    <!-- Icon -->
                    <div class="relative w-7 h-7 flex items-center justify-center rounded-full transition-all duration-300"
                        style="{{ $active === 'menu' ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : 'background-color: transparent;' }}">
                        <svg class="w-5 h-5 transition-colors duration-300"
                            style="color: {{ $active === 'menu' ? 'white' : 'var(--color-text)' }};"
                            fill="{{ $active === 'menu' ? 'currentColor' : 'none' }}" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </div>
                </div>

                <!-- Label -->
                <span class="text-xs font-semibold transition-colors duration-300"
                    style="color: {{ $active === 'menu' ? 'var(--color-accent)' : 'var(--color-text)' }};">
                    Home
                </span>
            </a>

            <!-- Cart / Keranjang -->
            <a href="{{ route('customer.cart.index') }}"
                class="flex flex-col items-center gap-1 py-2 px-6 rounded-xl transition-all duration-300 group relative {{ $active === 'cart' ? 'scale-110' : 'hover:scale-105' }}"
                style="{{ $active === 'cart' ? 'background: linear-gradient(135deg, rgba(244, 160, 36, 0.1) 0%, rgba(244, 160, 36, 0.05) 100%);' : '' }}">
                <!-- Icon Container -->
                <div class="relative">
                    <!-- Glow Effect for Active -->
                    @if ($active === 'cart')
                        <div class="absolute inset-0 rounded-full blur-md opacity-50"
                            style="background-color: var(--color-accent);"></div>
                    @endif

                    <!-- Icon -->
                    <div class="relative w-7 h-7 flex items-center justify-center rounded-full transition-all duration-300"
                        style="{{ $active === 'cart' ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : 'background-color: transparent;' }}">
                        <svg class="w-5 h-5 transition-colors duration-300"
                            style="color: {{ $active === 'cart' ? 'white' : 'var(--color-text)' }};"
                            fill="{{ $active === 'cart' ? 'currentColor' : 'none' }}" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>

                    <!-- Cart Count Badge -->
                    <div x-show="$root.cartCount > 0" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="transform scale-0" x-transition:enter-end="transform scale-100"
                        class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow-lg"
                        style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                        <span x-text="$root.cartCount > 99 ? '99+' : $root.cartCount"></span>
                    </div>
                </div>

                <!-- Label -->
                <span class="text-xs font-semibold transition-colors duration-300"
                    style="color: {{ $active === 'cart' ? 'var(--color-accent)' : 'var(--color-text)' }};">
                    Keranjang
                </span>
            </a>

            <!-- Order History / Riwayat -->
            <a href="{{ route('customer.orders.history') }}"
                class="flex flex-col items-center gap-1 py-2 px-6 rounded-xl transition-all duration-300 group {{ $active === 'history' ? 'scale-110' : 'hover:scale-105' }}"
                style="{{ $active === 'history' ? 'background: linear-gradient(135deg, rgba(244, 160, 36, 0.1) 0%, rgba(244, 160, 36, 0.05) 100%);' : '' }}">
                <!-- Icon Container -->
                <div class="relative">
                    <!-- Glow Effect for Active -->
                    @if ($active === 'history')
                        <div class="absolute inset-0 rounded-full blur-md opacity-50"
                            style="background-color: var(--color-accent);"></div>
                    @endif

                    <!-- Icon -->
                    <div class="relative w-7 h-7 flex items-center justify-center rounded-full transition-all duration-300"
                        style="{{ $active === 'history' ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : 'background-color: transparent;' }}">
                        <svg class="w-5 h-5 transition-colors duration-300"
                            style="color: {{ $active === 'history' ? 'white' : 'var(--color-text)' }};"
                            fill="{{ $active === 'history' ? 'currentColor' : 'none' }}" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Label -->
                <span class="text-xs font-semibold transition-colors duration-300"
                    style="color: {{ $active === 'history' ? 'var(--color-accent)' : 'var(--color-text)' }};">
                    Riwayat
                </span>
            </a>
        </div>
    </div>
</nav>

<!-- Bottom Padding Spacer (to prevent content from being hidden behind fixed nav) -->
<div class="h-20"></div>
