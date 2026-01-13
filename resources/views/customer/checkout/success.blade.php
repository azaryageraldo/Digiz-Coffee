<x-customer-layout title="Pembayaran Berhasil">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-2xl w-full">
            <!-- Success Icon -->
            <div class="text-center mb-8">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold mb-2" style="color: var(--color-primary);">Pesanan Berhasil!</h1>
                <p class="text-gray-600">Terima kasih telah memesan di Digiz Coffee</p>
            </div>

            <!-- Order Details Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                    <div>
                        <p class="text-sm text-gray-500">No. Pesanan</p>
                        <p class="text-2xl font-bold" style="color: var(--color-accent);">
                            #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Meja</p>
                        <p class="text-2xl font-bold" style="color: var(--color-primary);">
                            {{ $order->table->table_number }}</p>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="mb-6">
                    <h3 class="font-bold text-sm text-gray-700 mb-3">Informasi Pelanggan</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama:</span>
                            <span class="font-semibold">{{ $order->customer_name ?? 'Guest' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">No. Telepon:</span>
                            <span class="font-semibold">{{ $order->customer_phone ?? '-' }}</span>
                        </div>
                        @if ($order->customer_email)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Email:</span>
                                <span class="font-semibold">{{ $order->customer_email }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-6">
                    <h3 class="font-bold text-sm text-gray-700 mb-3">Detail Pesanan</h3>
                    <div class="space-y-3">
                        @foreach ($order->orderItems as $item)
                            <div class="flex justify-between text-sm">
                                <div class="flex-1">
                                    <p class="font-semibold">{{ $item->menu->name }}</p>
                                    <p class="text-gray-500 text-xs">{{ $item->quantity }}x Rp
                                        {{ number_format($item->price, 0, ',', '.') }}</p>
                                    @if ($item->notes)
                                        <p class="text-gray-400 text-xs italic">{{ $item->notes }}</p>
                                    @endif
                                </div>
                                <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <!-- Total -->
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex justify-between text-lg font-bold">
                            <span style="color: var(--color-primary);">Total Pembayaran</span>
                            <span style="color: var(--color-accent);">Rp
                                {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mt-6 p-4 rounded-xl" style="background-color: #FFF3E0;">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color: var(--color-accent);" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="font-semibold text-sm" style="color: var(--color-primary);">Pesanan Anda
                                    Sedang
                                    Diproses</p>
                                <p class="text-xs text-gray-600 mt-1">Mohon tunggu, pesanan Anda akan segera disiapkan
                                    oleh
                                    dapur kami.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <a href="{{ route('customer.menu.index') }}"
                        class="flex-1 py-3 px-6 rounded-xl font-semibold text-center transition-all border-2"
                        style="border-color: var(--color-accent); color: var(--color-accent);">
                        Pesan Lagi
                    </a>
                    <a href="{{ route('customer.orders.history') }}"
                        class="flex-1 py-3 px-6 rounded-xl font-semibold text-white text-center transition-all"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                        Lihat Riwayat
                    </a>
                </div>
            </div>
        </div>
</x-customer-layout>
