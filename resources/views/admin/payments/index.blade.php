<x-admin-layout title="Manajemen Pembayaran">
    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Manajemen Pembayaran']]" />
    </x-slot>

    <!-- Toast Notifications -->
    @if (session('success'))
        <x-admin.toast type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-admin.toast type="error" :message="session('error')" />
    @endif

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Transactions -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Transaksi</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $totalTransactions }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #2196F3 0%, #1565C0 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Today Revenue -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Pendapatan Hari Ini</p>
                        <p class="text-2xl font-bold" style="color: var(--color-accent);">Rp
                            {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Month Revenue -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Pendapatan Bulan Ini</p>
                        <p class="text-2xl font-bold" style="color: var(--color-success);">Rp
                            {{ number_format($monthRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388E3C 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 00-2-2m0 0h2a2 2 0 012 2v6a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Payment Method Filter -->
                    <div>
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            Metode Pembayaran
                        </label>
                        <select name="payment_method"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                            <option value="">Semua Metode</option>
                            <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS
                            </option>
                            <option value="e-wallet" {{ request('payment_method') == 'e-wallet' ? 'selected' : '' }}>
                                E-Wallet</option>
                            <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash
                            </option>
                        </select>
                    </div>

                    <!-- Date From -->
                    <div>
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            Dari Tanggal
                        </label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            Sampai Tanggal
                        </label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                    </div>
                </div>

                <!-- Search -->
                <div class="flex gap-3">
                    <div class="flex-1">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari ID transaksi, ID pesanan, atau nama pelanggan..."
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                    </div>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        Filter
                    </button>
                    <a href="{{ route('admin.payments.index') }}"
                        class="px-6 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Payments Table -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            @if ($payments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">ID Transaksi</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Pesanan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Pelanggan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Jumlah</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Metode</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr class="border-b hover:bg-gray-50 transition-colors"
                                    style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4">
                                        <p class="font-mono text-sm font-semibold" style="color: var(--color-text);">
                                            {{ $payment->transaction_id ?? '#' . $payment->id }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-text);">
                                            #{{ $payment->order_id }}</p>
                                        <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">Meja
                                            {{ $payment->order->table->table_number }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($payment->order->customer_name)
                                            <p class="font-medium" style="color: var(--color-text);">
                                                {{ $payment->order->customer_name }}</p>
                                            @if ($payment->order->customer_phone)
                                                <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">
                                                    {{ $payment->order->customer_phone }}</p>
                                            @endif
                                        @else
                                            <span class="text-sm italic"
                                                style="color: var(--color-text); opacity: 0.4;">Guest</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-lg" style="color: var(--color-accent);">Rp
                                            {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($payment->payment_method == 'qris')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #fff3e0; color: #e65100;">
                                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                                    </path>
                                                </svg>
                                                QRIS
                                            </span>
                                        @elseif($payment->payment_method == 'e-wallet')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #e3f2fd; color: #1565c0;">
                                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                                                    </path>
                                                </svg>
                                                E-Wallet
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #e8f5e9; color: #2e7d32;">
                                                {{ ucfirst($payment->payment_method) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full border-2 flex items-center gap-1 w-fit"
                                            style="border-color: var(--color-success); color: var(--color-success);">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            LUNAS
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm" style="color: var(--color-text);">
                                            {{ $payment->paid_at->format('d/m/Y') }}</p>
                                        <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $payment->paid_at->format('H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <!-- Detail Button -->
                                            <a href="{{ route('admin.payments.show', $payment) }}"
                                                class="p-2 rounded-lg transition-colors hover:bg-blue-50"
                                                style="color: #42a5f5;" title="Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </a>

                                            <!-- Print Receipt Button -->
                                            <a href="{{ route('admin.payments.receipt', $payment) }}" target="_blank"
                                                class="p-2 rounded-lg transition-colors hover:bg-orange-50"
                                                style="color: var(--color-accent);" title="Cetak Nota">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($payments->hasPages())
                    <div class="px-6 py-4 border-t" style="border-color: #e5e5e5;">
                        {{ $payments->links() }}
                    </div>
                @endif
            @else
                <div class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4"
                            style="background-color: #f5f5f5;">
                            <svg class="w-10 h-10" style="color: var(--color-text); opacity: 0.3;" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold mb-1" style="color: var(--color-text);">Belum Ada Transaksi
                        </p>
                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">Transaksi pembayaran akan
                            muncul di sini</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
