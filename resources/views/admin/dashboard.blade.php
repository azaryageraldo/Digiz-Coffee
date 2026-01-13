<x-admin-layout title="Dashboard">
    <!-- Breadcrumb Slot -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Dashboard']]" />
    </x-slot>

    <!-- Toast Notifications -->
    @if (session('success'))
        <x-admin.toast type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-admin.toast type="error" :message="session('error')" />
    @endif

    <div class="space-y-6">
        <!-- Welcome Card -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-2xl font-bold mb-1" style="color: var(--color-primary);">
                        Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}! 👋
                    </h3>
                    <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                        {{ now()->isoFormat('dddd, D MMMM YYYY • HH:mm') }} WIB
                    </p>
                </div>
                <div class="hidden md:block">
                    <div class="px-4 py-2 rounded-xl"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <p class="text-white text-sm font-semibold">Panel Admin</p>
                    </div>
                </div>
            </div>
            <p style="color: var(--color-text); opacity: 0.7;">
                Kelola pesanan, menu, dan operasional kafe Anda dari sini dengan mudah dan efisien.
            </p>
        </div>

        <!-- Stats Grid - Row 1 -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Pesanan Hari Ini -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border hover:shadow-md transition-shadow duration-200"
                style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm mb-1 font-medium" style="color: var(--color-text); opacity: 0.6;">Pesanan Hari Ini
                </p>
                <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $todayOrders }}</p>
                <p class="text-xs mt-2" style="color: var(--color-text); opacity: 0.6;">
                    Total hari ini
                </p>
            </div>

            <!-- Pendapatan Hari Ini -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border hover:shadow-md transition-shadow duration-200"
                style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm mb-1 font-medium" style="color: var(--color-text); opacity: 0.6;">Pendapatan Hari Ini
                </p>
                <p class="text-3xl font-bold" style="color: var(--color-primary);">Rp
                    {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                <p class="text-xs mt-2" style="color: var(--color-success);">
                    <span class="font-semibold">{{ $paidTransactions }}</span> transaksi lunas
                </p>
            </div>

            <!-- Pesanan Diproses -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border hover:shadow-md transition-shadow duration-200"
                style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm mb-1 font-medium" style="color: var(--color-text); opacity: 0.6;">Sedang Diproses</p>
                <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $ordersByStatus['diproses'] }}</p>
                <p class="text-xs mt-2" style="color: var(--color-text); opacity: 0.6;">
                    <span class="font-semibold">{{ $ordersByStatus['pending'] }}</span> pending
                </p>
            </div>

            <!-- Meja Terisi -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border hover:shadow-md transition-shadow duration-200"
                style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388e3c 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm mb-1 font-medium" style="color: var(--color-text); opacity: 0.6;">Meja Terisi</p>
                <p class="text-3xl font-bold" style="color: var(--color-primary);">
                    {{ $summary['occupied_tables'] }}/{{ $summary['total_tables'] }}
                </p>
                <p class="text-xs mt-2" style="color: var(--color-text); opacity: 0.6;">
                    Kapasitas: <span
                        class="font-semibold">{{ $summary['total_tables'] > 0 ? round(($summary['occupied_tables'] / $summary['total_tables']) * 100) : 0 }}%</span>
                </p>
            </div>
        </div>

        <!-- Menu Terlaris & Ringkasan -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Menu Terlaris (Quantity) -->
            <div class="bg-white rounded-2xl shadow-sm border" style="border-color: #e5e5e5;">
                <div class="px-6 py-4 border-b" style="border-color: #e5e5e5;">
                    <h3 class="text-lg font-bold" style="color: var(--color-primary);">Menu Terlaris (Jumlah)</h3>
                    <p class="text-sm mt-0.5" style="color: var(--color-text); opacity: 0.6;">Berdasarkan jumlah
                        pesanan</p>
                </div>
                <div class="p-6">
                    @if ($topMenusByQuantity->count() > 0)
                        <div class="space-y-4">
                            @foreach ($topMenusByQuantity as $index => $item)
                                <div class="flex items-center gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center font-bold text-white"
                                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold truncate" style="color: var(--color-text);">
                                            {{ $item->menu->name }}</p>
                                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $item->total_quantity }} porsi • {{ $item->order_count }} pesanan
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold" style="color: var(--color-primary);">Rp
                                            {{ number_format($item->total_quantity * $item->menu->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Menu Terlaris (Revenue) -->
            <div class="bg-white rounded-2xl shadow-sm border" style="border-color: #e5e5e5;">
                <div class="px-6 py-4 border-b" style="border-color: #e5e5e5;">
                    <h3 class="text-lg font-bold" style="color: var(--color-primary);">Menu Terlaris (Pendapatan)</h3>
                    <p class="text-sm mt-0.5" style="color: var(--color-text); opacity: 0.6;">Berdasarkan total
                        pendapatan</p>
                </div>
                <div class="p-6">
                    @if ($topMenusByRevenue->count() > 0)
                        <div class="space-y-4">
                            @foreach ($topMenusByRevenue as $index => $item)
                                <div class="flex items-center gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center font-bold text-white"
                                        style="background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold truncate" style="color: var(--color-text);">
                                            {{ $item->menu->name }}</p>
                                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $item->total_quantity }} porsi terjual
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold" style="color: var(--color-primary);">Rp
                                            {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Ringkasan Data -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background-color: #e8f5e9;">
                        <svg class="w-6 h-6" style="color: var(--color-success);" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: var(--color-text); opacity: 0.6;">Total Menu</p>
                        <p class="text-2xl font-bold" style="color: var(--color-primary);">
                            {{ $summary['total_menus'] }}</p>
                        <p class="text-xs mt-1" style="color: var(--color-success);">
                            <span class="font-semibold">{{ $summary['available_menus'] }}</span> tersedia
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background-color: #fff3e0;">
                        <svg class="w-6 h-6" style="color: var(--color-accent);" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: var(--color-text); opacity: 0.6;">Total Kategori
                        </p>
                        <p class="text-2xl font-bold" style="color: var(--color-primary);">
                            {{ $summary['total_categories'] }}</p>
                        <p class="text-xs mt-1" style="color: var(--color-text); opacity: 0.6;">
                            Kategori menu
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background-color: #e3f2fd;">
                        <svg class="w-6 h-6" style="color: #42a5f5;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: var(--color-text); opacity: 0.6;">Total Meja</p>
                        <p class="text-2xl font-bold" style="color: var(--color-primary);">
                            {{ $summary['total_tables'] }}</p>
                        <p class="text-xs mt-1" style="color: var(--color-text); opacity: 0.6;">
                            Meja tersedia
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="bg-white rounded-2xl shadow-sm border" style="border-color: #e5e5e5;">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color: #e5e5e5;">
                <div>
                    <h3 class="text-lg font-bold" style="color: var(--color-primary);">Pesanan Terbaru</h3>
                    <p class="text-sm mt-0.5" style="color: var(--color-text); opacity: 0.6;">10 pesanan terakhir</p>
                </div>
                <a href="{{ route('admin.orders.index') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 hover:shadow-md"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%); color: white;">
                    Lihat Semua
                </a>
            </div>
            <div class="p-6">
                @if ($recentOrders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b" style="border-color: #e5e5e5;">
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Meja</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Pelanggan</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Pembayaran</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Waktu</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider"
                                        style="color: var(--color-text); opacity: 0.6;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr class="border-b hover:bg-gray-50 transition-colors"
                                        style="border-color: #e5e5e5;">
                                        <td class="px-4 py-4 text-sm font-medium" style="color: var(--color-text);">
                                            #{{ $order->id }}</td>
                                        <td class="px-4 py-4 text-sm" style="color: var(--color-text);">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                                style="background-color: #e3f2fd; color: #1565c0;">
                                                Meja {{ $order->table->table_number }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-sm" style="color: var(--color-text);">
                                            {{ $order->customer_name ?? 'Guest' }}</td>
                                        <td class="px-4 py-4 text-sm font-semibold"
                                            style="color: var(--color-primary);">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td class="px-4 py-4 text-sm">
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
                                        <td class="px-4 py-4 text-sm">
                                            @if ($order->payment_status == 'lunas')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full border-2"
                                                    style="border-color: var(--color-success); color: var(--color-success);">
                                                    LUNAS
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full border-2"
                                                    style="border-color: #ff9800; color: #ff9800;">
                                                    BELUM
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm" style="color: var(--color-text);">
                                            {{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-4 text-sm">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors hover:bg-gray-100"
                                                style="color: var(--color-accent);">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-20 h-20 mx-auto mb-4 rounded-full flex items-center justify-center"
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
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
