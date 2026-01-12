<x-admin-layout title="Menu Terlaris">
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Laporan'], ['label' => 'Menu Terlaris']]" />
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
                    class="px-4 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                    style="background-color: #f5f5f5; color: var(--color-text);">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    Pesanan
                </a>
                <a href="{{ route('admin.reports.best-selling') }}"
                    class="px-4 py-2.5 rounded-xl font-medium text-white transition-all duration-200"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    Menu Terlaris
                </a>
            </div>

            <!-- Date Filter & Sort -->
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
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">Urutkan
                            Berdasarkan</label>
                        <select name="sort_by"
                            class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                            style="border-color: #e5e5e5;">
                            <option value="quantity" {{ $sortBy == 'quantity' ? 'selected' : '' }}>Jumlah Terjual
                            </option>
                            <option value="revenue" {{ $sortBy == 'revenue' ? 'selected' : '' }}>Pendapatan</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">Filter</button>
                    <a href="{{ route('admin.reports.best-selling.pdf', ['date_from' => $dateFrom, 'date_to' => $dateTo, 'sort_by' => $sortBy]) }}"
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
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Menu Terlaris</p>
                        <p class="text-xl font-bold" style="color: var(--color-primary);">
                            {{ $topMenu['menu']->name ?? '-' }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Terjual</p>
                        <p class="text-3xl font-bold" style="color: var(--color-accent);">{{ $totalQuantity }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Pendapatan</p>
                        <p class="text-2xl font-bold" style="color: var(--color-success);">Rp
                            {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388E3C 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Kategori Terpopuler
                        </p>
                        <p class="text-xl font-bold" style="color: var(--color-primary);">
                            {{ $topCategory['category'] ?? '-' }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top 10 Menu -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            <div class="p-6 border-b" style="border-color: #e5e5e5;">
                <h3 class="text-lg font-bold" style="color: var(--color-primary);">Top 10 Menu
                    {{ $sortBy == 'revenue' ? 'Berdasarkan Pendapatan' : 'Berdasarkan Jumlah Terjual' }}</h3>
            </div>
            @if ($topMenus->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Rank</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Menu</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Qty Terjual</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Pendapatan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase"
                                    style="color: var(--color-text); opacity: 0.7;">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topMenus as $index => $data)
                                <tr class="border-b hover:bg-gray-50 transition-colors"
                                    style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4">
                                        @if ($index == 0)
                                            <span
                                                class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-white"
                                                style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">1</span>
                                        @elseif($index == 1)
                                            <span
                                                class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-white"
                                                style="background: linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%);">2</span>
                                        @elseif($index == 2)
                                            <span
                                                class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-white"
                                                style="background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);">3</span>
                                        @else
                                            <span
                                                class="w-8 h-8 rounded-full flex items-center justify-center font-bold"
                                                style="background-color: #f5f5f5; color: var(--color-text);">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-text);">
                                            {{ $data['menu']->name }}</p>
                                    </td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 text-xs font-semibold rounded-full"
                                            style="background-color: #e8f5e9; color: #2e7d32;">{{ $data['menu']->category->name }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold" style="color: var(--color-accent);">
                                            {{ $data['total_quantity'] }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-lg" style="color: var(--color-success);">Rp
                                            {{ number_format($data['total_revenue'], 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 h-2 rounded-full" style="background-color: #e5e5e5;">
                                                <div class="h-2 rounded-full"
                                                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%); width: {{ $data['percentage'] }}%;">
                                                </div>
                                            </div>
                                            <span class="text-sm font-semibold"
                                                style="color: var(--color-text);">{{ number_format($data['percentage'], 1) }}%</span>
                                        </div>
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

        <!-- Category Breakdown -->
        @if ($categoryStats->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <h3 class="text-lg font-bold mb-4" style="color: var(--color-primary);">Breakdown per Kategori</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($categoryStats as $category)
                        <div class="p-4 rounded-xl" style="background-color: #fafafa;">
                            <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">
                                {{ $category['category'] }}</p>
                            <p class="text-xl font-bold mb-1" style="color: var(--color-accent);">
                                {{ $category['total_quantity'] }} item</p>
                            <p class="text-lg font-semibold" style="color: var(--color-success);">Rp
                                {{ number_format($category['total_revenue'], 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
