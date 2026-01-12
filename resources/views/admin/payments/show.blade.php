<x-admin-layout title="Detail Pembayaran">
    <!-- Back Button -->
    <x-slot name="backUrl">{{ route('admin.payments.index') }}</x-slot>

    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[
            ['label' => 'Manajemen Pembayaran', 'url' => route('admin.payments.index')],
            ['label' => 'Detail Pembayaran'],
        ]" />
    </x-slot>

    <div class="space-y-6">
        <!-- Payment Header -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-bold mb-2" style="color: var(--color-primary);">Detail Transaksi</h3>
                    <p class="font-mono text-lg font-semibold mb-3" style="color: var(--color-text);">
                        {{ $payment->transaction_id ?? '#' . $payment->id }}</p>
                    <div class="flex flex-wrap items-center gap-3">
                        @if ($payment->payment_method == 'qris')
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #fff3e0; color: #e65100;">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                    </path>
                                </svg>
                                QRIS
                            </span>
                        @elseif($payment->payment_method == 'e-wallet')
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #e3f2fd; color: #1565c0;">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                                    </path>
                                </svg>
                                E-Wallet
                            </span>
                        @else
                            <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                style="background-color: #e8f5e9; color: #2e7d32;">
                                {{ ucfirst($payment->payment_method) }}
                            </span>
                        @endif

                        <span class="px-4 py-2 text-sm font-semibold rounded-full border-2 flex items-center gap-1"
                            style="border-color: var(--color-success); color: var(--color-success);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            LUNAS
                        </span>
                    </div>
                    <p class="text-sm mt-2" style="color: var(--color-text); opacity: 0.6;">
                        {{ $payment->paid_at->format('d F Y, H:i') }} WIB
                    </p>
                </div>

                <div class="flex gap-2">
                    <!-- Print Receipt Button -->
                    <a href="{{ route('admin.payments.receipt', $payment) }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Cetak Nota
                    </a>

                    <!-- View Order Button -->
                    <a href="{{ route('admin.orders.show', $payment->order) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        Lihat Pesanan
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Payment Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Information -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Informasi Pesanan</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">ID Pesanan</p>
                            <p class="font-semibold" style="color: var(--color-text);">#{{ $payment->order->id }}</p>
                        </div>
                        <div>
                            <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Nomor Meja</p>
                            <span class="px-3 py-1 text-sm font-semibold rounded-full"
                                style="background-color: #e3f2fd; color: #1565c0;">
                                Meja {{ $payment->order->table->table_number }}
                            </span>
                        </div>
                        <div>
                            <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Status Pesanan</p>
                            @if ($payment->order->status == 'pending')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                    style="background-color: #e3f2fd; color: #1565c0;">Pending</span>
                            @elseif($payment->order->status == 'diproses')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                    style="background-color: #fff3e0; color: #e65100;">Diproses</span>
                            @elseif($payment->order->status == 'selesai')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                    style="background-color: #e8f5e9; color: #2e7d32;">Selesai</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Waktu Pesanan</p>
                            <p class="text-sm" style="color: var(--color-text);">
                                {{ $payment->order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items Summary -->
                <div class="bg-white rounded-2xl shadow-sm border" style="border-color: #e5e5e5;">
                    <div class="p-6 border-b" style="border-color: #e5e5e5;">
                        <h4 class="text-lg font-bold" style="color: var(--color-primary);">Item Pesanan</h4>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @foreach ($payment->order->orderItems as $item)
                                <div class="flex justify-between items-center p-3 rounded-lg"
                                    style="background-color: #fafafa;">
                                    <div class="flex-1">
                                        <p class="font-semibold" style="color: var(--color-text);">
                                            {{ $item->menu->name }}</p>
                                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <p class="font-bold" style="color: var(--color-primary);">Rp
                                        {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Summary & Customer Info -->
            <div class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Informasi Pelanggan</h4>
                    <div class="space-y-3">
                        @if ($payment->order->customer_name)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Nama</p>
                                <p class="font-medium" style="color: var(--color-text);">
                                    {{ $payment->order->customer_name }}</p>
                            </div>
                        @endif
                        @if ($payment->order->customer_phone)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Telepon</p>
                                <p class="font-medium" style="color: var(--color-text);">
                                    {{ $payment->order->customer_phone }}</p>
                            </div>
                        @endif
                        @if ($payment->order->customer_email)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Email</p>
                                <p class="font-medium" style="color: var(--color-text);">
                                    {{ $payment->order->customer_email }}</p>
                            </div>
                        @endif
                        @if (!$payment->order->customer_name && !$payment->order->customer_phone && !$payment->order->customer_email)
                            <p class="text-sm italic" style="color: var(--color-text); opacity: 0.4;">Guest Order</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Ringkasan Pembayaran</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span style="color: var(--color-text); opacity: 0.7;">Subtotal</span>
                            <span class="font-medium" style="color: var(--color-text);">Rp
                                {{ number_format($payment->order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($payment->order->tax > 0)
                            <div class="flex justify-between">
                                <span style="color: var(--color-text); opacity: 0.7;">Pajak</span>
                                <span class="font-medium" style="color: var(--color-text);">Rp
                                    {{ number_format($payment->order->tax, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="border-t pt-3" style="border-color: #e5e5e5;">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold" style="color: var(--color-primary);">Total
                                    Dibayar</span>
                                <span class="text-2xl font-bold" style="color: var(--color-accent);">Rp
                                    {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Details -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                    <h4 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Detail Pembayaran</h4>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Metode Pembayaran
                            </p>
                            <p class="font-medium" style="color: var(--color-text);">
                                {{ strtoupper($payment->payment_method) }}</p>
                        </div>
                        @if ($payment->transaction_id)
                            <div>
                                <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">ID Transaksi
                                </p>
                                <p class="font-mono text-sm font-medium" style="color: var(--color-text);">
                                    {{ $payment->transaction_id }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-xs mb-1" style="color: var(--color-text); opacity: 0.6;">Waktu Pembayaran
                            </p>
                            <p class="font-medium" style="color: var(--color-text);">
                                {{ $payment->paid_at->format('d F Y, H:i:s') }} WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
