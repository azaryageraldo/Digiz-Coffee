<x-admin-layout title="Manajemen Pesanan">
    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Manajemen Pesanan']]" />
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
            <!-- Total Orders -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Pesanan</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $totalOrders }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #2196F3 0%, #1565C0 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Orders In Progress -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Sedang Diproses</p>
                        <p class="text-3xl font-bold" style="color: #FF9800;">{{ $ordersInProgress }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Orders Completed -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Selesai</p>
                        <p class="text-3xl font-bold" style="color: var(--color-success);">{{ $ordersCompleted }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388E3C 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            Status
                        </label>
                        <select name="status"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses
                            </option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai
                            </option>
                            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                                Dibatalkan</option>
                        </select>
                    </div>

                    <!-- Table Filter -->
                    <div>
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                            Meja
                        </label>
                        <select name="table_id"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                            <option value="">Semua Meja</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}"
                                    {{ request('table_id') == $table->id ? 'selected' : '' }}>
                                    Meja {{ $table->table_number }}
                                </option>
                            @endforeach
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
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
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
                            placeholder="Cari ID pesanan, nama, atau nomor telepon..."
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
                    <a href="{{ route('admin.orders.index') }}"
                        class="px-6 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            @if ($orders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">ID Pesanan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Meja</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Pelanggan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Total</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Pembayaran</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr class="border-b hover:bg-gray-50 transition-colors"
                                    style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-text);">
                                            #{{ $order->id }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-sm font-semibold rounded-full"
                                            style="background-color: #e3f2fd; color: #1565c0;">
                                            Meja {{ $order->table->table_number }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($order->customer_name)
                                            <p class="font-medium" style="color: var(--color-text);">
                                                {{ $order->customer_name }}</p>
                                            @if ($order->customer_phone)
                                                <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">
                                                    {{ $order->customer_phone }}</p>
                                            @endif
                                        @else
                                            <span class="text-sm italic"
                                                style="color: var(--color-text); opacity: 0.4;">Guest</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold" style="color: var(--color-primary);">Rp
                                            {{ number_format($order->total, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($order->status == 'pending')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #e3f2fd; color: #1565c0;">Pending</span>
                                        @elseif($order->status == 'diproses')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #fff3e0; color: #e65100;">Diproses</span>
                                        @elseif($order->status == 'selesai')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #e8f5e9; color: #2e7d32;">Selesai</span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #ffebee; color: #c62828;">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full border-2"
                                            style="border-color: var(--color-success); color: var(--color-success);">
                                            LUNAS
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm" style="color: var(--color-text);">
                                            {{ $order->created_at->format('d/m/Y') }}</p>
                                        <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $order->created_at->format('H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <!-- Detail Button -->
                                            <a href="{{ route('admin.orders.show', $order) }}"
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

                                            <!-- Print Button -->
                                            <a href="{{ route('admin.orders.print', $order) }}" target="_blank"
                                                class="p-2 rounded-lg transition-colors hover:bg-green-50"
                                                style="color: var(--color-success);" title="Cetak untuk Dapur">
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
                @if ($orders->hasPages())
                    <div class="px-6 py-4 border-t" style="border-color: #e5e5e5;">
                        {{ $orders->links() }}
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
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold mb-1" style="color: var(--color-text);">Belum Ada Pesanan</p>
                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">Pesanan akan muncul di sini
                            setelah pelanggan melakukan pemesanan</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
