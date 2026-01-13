<x-customer-layout title="Riwayat Pesanan" active="history">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8" x-data="orderHistory()">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--color-primary);">Riwayat Pesanan</h1>
                    <p class="text-sm text-gray-600">Meja {{ session('table_number') }}</p>
                </div>
            </div>
            <p class="text-gray-600">Lihat semua pesanan Anda dan status pembayaran</p>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200"
                style="border-top-color: var(--color-accent);"></div>
            <p class="mt-4 text-gray-600">Memuat riwayat pesanan...</p>
        </div>

        <!-- Orders List -->
        <div x-show="!loading" class="space-y-4">
            <template x-for="order in orders" :key="order.id">
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <!-- Order Header -->
                    <div class="p-5 border-b border-gray-100"
                        style="background: linear-gradient(135deg, #FAF8F5 0%, #ffffff 100%);">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                                    style="background: linear-gradient(135deg, var(--color-primary) 0%, #2d2424 100%);">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">No. Pesanan</p>
                                    <p class="text-lg font-bold" style="color: var(--color-accent);"
                                        x-text="'#' + String(order.id).padStart(4, '0')"></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 font-medium">Tanggal & Waktu</p>
                                <p class="text-sm font-semibold" style="color: var(--color-primary);"
                                    x-text="formatDate(order.created_at)"></p>
                            </div>
                        </div>

                        <!-- Status Badges -->
                        <div class="flex flex-wrap gap-2">
                            <!-- Order Status -->
                            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold"
                                :class="{
                                    'bg-yellow-100 text-yellow-700': order.status === 'pending',
                                    'bg-blue-100 text-blue-700': order.status === 'diproses',
                                    'bg-green-100 text-green-700': order.status === 'selesai',
                                    'bg-red-100 text-red-700': order.status === 'dibatalkan'
                                }">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <template x-if="order.status === 'pending'">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </template>
                                    <template x-if="order.status === 'diproses'">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </template>
                                    <template x-if="order.status === 'selesai'">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </template>
                                    <template x-if="order.status === 'dibatalkan'">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </template>
                                </svg>
                                <span x-text="getStatusText(order.status)"></span>
                            </div>

                            <!-- Payment Status -->
                            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold"
                                :class="{
                                    'bg-gray-100 text-gray-700': order.payment_status === 'belum',
                                    'bg-green-100 text-green-700': order.payment_status === 'lunas'
                                }">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <template x-if="order.payment_status === 'lunas'">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </template>
                                    <template x-if="order.payment_status === 'belum'">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </template>
                                </svg>
                                <span x-text="order.payment_status === 'lunas' ? 'Lunas' : 'Belum Bayar'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-4 h-4" style="color: var(--color-accent);" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                </path>
                            </svg>
                            <h3 class="font-bold text-sm" style="color: var(--color-primary);">Detail Pesanan</h3>
                        </div>

                        <div class="space-y-3">
                            <template x-for="item in order.order_items" :key="item.id">
                                <div class="flex gap-3 p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                    <div class="flex-1">
                                        <p class="font-semibold text-sm mb-1" style="color: var(--color-primary);"
                                            x-text="item.menu.name"></p>
                                        <div class="flex items-center gap-2 text-xs text-gray-500">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                    </path>
                                                </svg>
                                                <span x-text="item.quantity + 'x'"></span>
                                            </span>
                                            <span>•</span>
                                            <span>Rp <span x-text="formatPrice(item.price)"></span></span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-sm" style="color: var(--color-accent);">
                                            Rp <span x-text="formatPrice(item.subtotal)"></span>
                                        </p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Total -->
                        <div class="mt-4 pt-4 border-t-2 border-dashed border-gray-200">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5" style="color: var(--color-primary);" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                    <span class="text-lg font-bold" style="color: var(--color-primary);">Total
                                        Pembayaran</span>
                                </div>
                                <span class="text-2xl font-bold" style="color: var(--color-accent);">
                                    Rp <span x-text="formatPrice(order.total)"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <div x-show="orders.length === 0 && !loading"
                class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #FAF8F5 0%, #f5f5f5 100%);">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold mb-2" style="color: var(--color-primary);">Belum Ada Pesanan</h2>
                <p class="text-gray-500 mb-8">Anda belum memiliki riwayat pesanan di meja ini.</p>
                <a href="{{ route('customer.menu.index') }}"
                    class="inline-flex items-center gap-2 px-8 py-3 rounded-xl font-bold text-white shadow-lg transition-all hover:scale-105 hover:shadow-xl"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    <span>Lihat Menu</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        function orderHistory() {
            return {
                orders: [],
                loading: true,

                init() {
                    this.fetchOrders();
                },

                async fetchOrders() {
                    try {
                        this.loading = true;
                        const response = await fetch('{{ route('customer.orders.data') }}');
                        const data = await response.json();
                        this.orders = data.orders || [];
                    } catch (error) {
                        console.error('Error fetching orders:', error);
                    } finally {
                        this.loading = false;
                    }
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },

                getStatusText(status) {
                    const statusMap = {
                        'pending': 'Menunggu',
                        'diproses': 'Diproses',
                        'selesai': 'Selesai',
                        'dibatalkan': 'Dibatalkan'
                    };
                    return statusMap[status] || status;
                }
            }
        }
    </script>
</x-customer-layout>
