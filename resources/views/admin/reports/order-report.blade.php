<x-admin-layout title="Laporan Pesanan">
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Laporan'], ['label' => 'Pesanan']]" />
    </x-slot>

    <div class="space-y-6">
        <!-- Tab Navigation -->
        <div class="bg-white rounded-2xl shadow-sm border" style="border-color: #e5e5e5;">
            <div class="flex flex-wrap gap-2 p-4 border-b" style="border-color: #e5e5e5;">
                <a href="{{ route('admin.reports.transaction') }}"
                    class="px-4 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                    style="background-color: #f5f5f5; color: var(--color-text);">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Transaksi
                </a>
                <a href="{{ route('admin.reports.order') }}"
                    class="px-4 py-2.5 rounded-xl font-medium text-white transition-all duration-200"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    Pesanan
                </a>
                <a href="{{ route('admin.reports.best-selling') }}"
                    class="px-4 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                    style="background-color: #f5f5f5; color: var(--color-text);">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    Menu Terlaris
                </a>
            </div>

            <!-- Date Filter -->
            <div class="p-6">
                <form method="GET" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">Dari
                            Tanggal</label>
                        <input type="date" name="date_from" value="{{ $dateFrom }}"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5;">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">Sampai
                            Tanggal</label>
                        <input type="date" name="date_to" value="{{ $dateTo }}"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5;">
                    </div>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">Filter</button>
                    <a href="{{ route('admin.reports.order.pdf', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
                        class="px-6 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export PDF
                    </a>
                </form>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Pesanan</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $totalOrders }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #2196F3 0%, #1565C0 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Selesai</p>
                        <p class="text-3xl font-bold" style="color: var(--color-success);">{{ $completedOrders }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388E3C 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Diproses</p>
                        <p class="text-3xl font-bold" style="color: #FF9800;">{{ $processingOrders }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Meja Paling Aktif</p>
                        <p class="text-3xl font-bold" style="color: var(--color-accent);">{{ $mostActiveTable }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders per Table -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            <div class="p-6 border-b" style="border-color: #e5e5e5;">
                <h3 class="text-lg font-bold" style="color: var(--color-primary);">Pesanan per Meja</h3>
            </div>
            @if ($ordersByTable->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Meja</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Total Pesanan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Total Pendapatan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordersByTable as $data)
                                <tr class="border-b hover:bg-gray-50 transition-colors"
                                    style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4"><span class="px-3 py-1 text-sm font-semibold rounded-full"
                                            style="background-color: #e3f2fd; color: #1565c0;">Meja
                                            {{ $data['table']->table_number }}</span></td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold" style="color: var(--color-primary);">
                                            {{ $data['total_orders'] }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-lg" style="color: var(--color-success);">Rp
                                            {{ number_format($data['total_revenue'], 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-accent);">Rp
                                            {{ number_format($data['average'], 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <p class="text-lg font-semibold" style="color: var(--color-text);">Tidak Ada Data</p>
                </div>
            @endif
        </div>

        <!-- Orders per Menu -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            <div class="p-6 border-b" style="border-color: #e5e5e5;">
                <h3 class="text-lg font-bold" style="color: var(--color-primary);">Pesanan per Menu</h3>
            </div>
            @if ($ordersByMenu->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Menu</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Jumlah Order</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Total Qty</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordersByMenu as $data)
                                <tr class="border-b hover:bg-gray-50 transition-colors"
                                    style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-text);">
                                            {{ $data['menu']->name }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold" style="color: var(--color-primary);">
                                            {{ $data['total_orders'] }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold" style="color: var(--color-accent);">
                                            {{ $data['total_quantity'] }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-lg" style="color: var(--color-success);">Rp
                                            {{ number_format($data['total_revenue'], 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <p class="text-lg font-semibold" style="color: var(--color-text);">Tidak Ada Data</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
