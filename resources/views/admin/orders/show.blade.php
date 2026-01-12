<x-admin-layout title="Detail Pesanan">
    <!-- Back Button -->
    <x-slot name="backUrl">{{ route('admin.orders.index') }}</x-slot>

    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[
            ['label' => 'Manajemen Pesanan', 'url' => route('admin.orders.index')],
            ['label' => 'Detail Pesanan #' . $order->id],
        ]" />
    </x-slot>

    <!-- Toast Notifications -->
    @if (session('success'))
        <x-admin.toast type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-admin.toast type="error" :message="session('error')" />
    @endif

    <div class="space-y-6">
        <!-- Order Header -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-bold mb-2" style="color: var(--color-primary);">Pesanan #{{ $order->id }}
                    </h3>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-4 py-2 text-sm font-semibold rounded-full"
                            style="background-color: #e3f2fd; color: #1565c0;">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                            Meja {{ $order->table->table_number }}
                        </span>

                        @if ($order->status == 'pending')
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #e3f2fd; color: #1565c0;">Pending</span>
                        @elseif($order->status == 'diproses')
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #fff3e0; color: #e65100;">Diproses</span>
                        @elseif($order->status == 'selesai')
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #e8f5e9; color: #2e7d32;">Selesai</span>
                        @else
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #ffebee; color: #c62828;">Dibatalkan</span>
                        @endif

                        <span class="px-4 py-2 text-sm font-semibold rounded-full border-2"
                            style="border-color: var(--color-success); color: var(--color-success);">
                            LUNAS
                        </span>
                    </div>
                    <p class="text-sm mt-2" style="color: var(--color-text); opacity: 0.6;">
                        {{ $order->created_at->format('d F Y, H:i') }} WIB
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <!-- Update Status Buttons -->
                    @if ($order->status != 'selesai' && $order->status != 'dibatalkan')
                        @if ($order->status == 'pending')
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST"
                                class="inline">
                                @csrf
                                <input type="hidden" name="status" value="diproses">
                                <button type="submit" onclick="return confirm('Proses pesanan ini?')"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                                    style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Proses Pesanan
                                </button>
                            </form>
                        @endif

                        @if ($order->status == 'diproses')
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST"
                                class="inline">
                                @csrf
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" onclick="return confirm('Tandai pesanan selesai?')"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                                    style="background: linear-gradient(135deg, var(--color-success) 0%, #388E3C 100%);">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif
                    @endif

                    <!-- Print Button -->
                    <a href="{{ route('admin.orders.print', $order) }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-text);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Cetak
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Items -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border" style="border-color: #e5e5e5;">
                <div class="p-6 border-b" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold" style="color: var(--color-primary);">Item Pesanan</h4>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach ($order->orderItems as $item)
                            <div class="flex gap-4 p-4 rounded-xl" style="background-color: #fafafa;">
                                @if ($item->menu->image)
                                    <img src="{{ Storage::url($item->menu->image) }}" alt="{{ $item->menu->name }}"
                                        class="w-16 h-16 rounded-lg object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-lg flex items-center justify-center"
                                        style="background-color: #e5e5e5;">
                                        <svg class="w-8 h-8" style="color: var(--color-text); opacity: 0.3;"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <h5 class="font-semibold mb-1" style="color: var(--color-text);">
                                        {{ $item->menu->name }}</h5>
                                    <p class="text-sm mb-2" style="color: var(--color-text); opacity: 0.6;">
                                        {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </p>
                                    @if ($item->notes)
                                        <p class="text-xs italic px-2 py-1 rounded"
                                            style="background-color: #fff3e0; color: var(--color-text);">
                                            Catatan: {{ $item->notes }}
                                        </p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <p class="font-bold" style="color: var(--color-primary);">Rp
                                        {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary & Customer Info -->
            <div class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Informasi Pelanggan</h4>
                    <div class="space-y-3">
                        @if ($order->customer_name)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Nama</p>
                                <p class="font-medium" style="color: var(--color-text);">{{ $order->customer_name }}
                                </p>
                            </div>
                        @endif
                        @if ($order->customer_phone)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Telepon</p>
                                <p class="font-medium" style="color: var(--color-text);">{{ $order->customer_phone }}
                                </p>
                            </div>
                        @endif
                        @if ($order->customer_email)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Email</p>
                                <p class="font-medium" style="color: var(--color-text);">{{ $order->customer_email }}
                                </p>
                            </div>
                        @endif
                        @if (!$order->customer_name && !$order->customer_phone && !$order->customer_email)
                            <p class="text-sm italic" style="color: var(--color-text); opacity: 0.4;">Guest Order</p>
                        @endif
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Ringkasan Pembayaran</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span style="color: var(--color-text); opacity: 0.7;">Subtotal</span>
                            <span class="font-medium" style="color: var(--color-text);">Rp
                                {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($order->tax > 0)
                            <div class="flex justify-between">
                                <span style="color: var(--color-text); opacity: 0.7;">Pajak</span>
                                <span class="font-medium" style="color: var(--color-text);">Rp
                                    {{ number_format($order->tax, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="border-t pt-3" style="border-color: #e5e5e5;">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold" style="color: var(--color-primary);">Total</span>
                                <span class="text-2xl font-bold" style="color: var(--color-accent);">Rp
                                    {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                @if ($order->notes)
                    <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                        <h4 class="text-lg font-bold mb-3" style="color: var(--color-primary);">Catatan Pesanan</h4>
                        <p class="text-sm" style="color: var(--color-text);">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
