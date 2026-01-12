<x-customer-layout title="{{ $menu->name }}">
    <div x-data="menuDetailPage()" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('customer.menu.index') }}"
                class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors group">
                <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="font-semibold">Kembali ke Menu</span>
            </a>
        </div>

        <!-- Menu Detail Card -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100">
            <!-- Menu Image -->
            <div class="h-64 sm:h-96 bg-gray-100 relative overflow-hidden">
                @if ($menu->image)
                    <img src="{{ Storage::url($menu->image) }}" alt="{{ $menu->name }}"
                        class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

                <!-- Category Badge -->
                <div class="absolute top-4 right-4">
                    <span
                        class="px-3 py-1.5 rounded-full text-xs font-bold bg-orange-500 text-white shadow-lg backdrop-blur-md">
                        {{ $menu->category->name }}
                    </span>
                </div>
            </div>

            <!-- Menu Details -->
            <div class="p-6 sm:p-8">
                <!-- Title & Price -->
                <div class="mb-6">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3 leading-tight">
                        {{ $menu->name }}
                    </h1>
                    <div class="flex items-baseline gap-2">
                        <span class="text-sm text-gray-500 font-medium">Harga</span>
                        <span class="text-3xl font-bold" style="color: var(--color-accent);">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Description -->
                @if ($menu->description)
                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-gray-900 mb-2 uppercase tracking-wide">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $menu->description }}</p>
                    </div>
                @endif

                <!-- Quantity Selector -->
                <div class="mb-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wide">Jumlah Pesanan</h3>
                    <div class="flex items-center gap-4">
                        <button @click="if(quantity > 1) quantity--"
                            class="w-12 h-12 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center font-bold text-xl transition-all active:scale-95">
                            -
                        </button>
                        <span class="text-2xl font-bold text-gray-900 min-w-[3rem] text-center"
                            x-text="quantity"></span>
                        <button @click="quantity++"
                            class="w-12 h-12 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center font-bold text-xl transition-all active:scale-95">
                            +
                        </button>
                    </div>
                </div>

                <!-- Notes Section -->
                <div class="mb-8">
                    <label class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wide flex items-center gap-2">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Catatan Pesanan (Opsional)
                    </label>
                    <textarea x-model="note" rows="3"
                        class="w-full bg-gray-50 border-gray-200 rounded-xl p-4 text-sm focus:border-orange-500 focus:ring-orange-500 resize-none transition-colors"
                        placeholder="Contoh: Kurangi gula, pedas sedang, pisahkan saus..."></textarea>
                </div>

                <!-- Total & Add to Cart -->
                <div class="border-t border-gray-100 pt-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-sm text-gray-500 block mb-1">Total Harga</span>
                            <span class="text-3xl font-bold text-gray-900">
                                Rp <span x-text="formatPrice({{ $menu->price }} * quantity)"></span>
                            </span>
                        </div>
                    </div>

                    <button @click="addToCart()"
                        class="w-full py-4 rounded-xl font-bold text-white shadow-lg shadow-orange-500/30 hover:shadow-xl hover:shadow-orange-500/40 active:scale-[0.98] transition-all flex items-center justify-center gap-2 text-lg"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Tambahkan ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function menuDetailPage() {
            return {
                quantity: 1,
                note: '',

                addToCart() {
                    // Dispatch event to layout
                    this.$dispatch('add-to-cart', {
                        id: {{ $menu->id }},
                        name: '{{ $menu->name }}',
                        price: {{ $menu->price }},
                        quantity: this.quantity,
                        note: this.note
                    });

                    // Reset form
                    this.quantity = 1;
                    this.note = '';
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                }
            }
        }
    </script>
</x-customer-layout>
