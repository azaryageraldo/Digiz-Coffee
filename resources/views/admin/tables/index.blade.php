<x-admin-layout title="Manajemen Meja">
    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Manajemen Meja']]" />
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
            <!-- Total Tables -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Meja</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $totalTables }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #2196F3 0%, #1565C0 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Available Tables -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Meja Tersedia</p>
                        <p class="text-3xl font-bold" style="color: var(--color-success);">{{ $availableTables }}</p>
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

            <!-- Occupied Tables -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Meja Terisi</p>
                        <p class="text-3xl font-bold" style="color: #F44336;">{{ $occupiedTables }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #F44336 0%, #C62828 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions & Filter -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.tables.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Tambah Meja
                    </a>

                    <a href="{{ route('admin.tables.print-all-barcodes') }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Cetak Semua QR Code
                    </a>
                </div>

                <!-- Status Filter -->
                <form method="GET" class="flex items-center gap-3">
                    <label class="text-sm font-semibold" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                            </path>
                        </svg>
                        Filter Status:
                    </label>
                    <select name="status" onchange="this.form.submit()"
                        class="px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none font-medium"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                        <option value="">Semua </option>
                        <option value="kosong" {{ request('status') == 'kosong' ? 'selected' : '' }}>✓ Kosong</option>
                        <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>● Terisi</option>
                        <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>⏱ Reserved
                        </option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Tables Grid -->
        @if ($tables->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($tables as $table)
                    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden transition-all duration-200 hover:shadow-md"
                        style="border-color: #e5e5e5;">
                        <!-- Table Header -->
                        <div class="p-6 text-center"
                            style="background: linear-gradient(135deg, var(--color-primary) 0%, #2d2424 100%);">
                            <p class="text-sm font-medium text-white/70 mb-1">Meja</p>
                            <p class="text-5xl font-bold text-white">{{ $table->table_number }}</p>
                        </div>

                        <!-- Table Body -->
                        <div class="p-6 space-y-4">
                            <!-- Status Badge -->
                            <div class="flex justify-center">
                                @if ($table->status == 'kosong')
                                    <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                        style="background-color: #e8f5e9; color: #2e7d32;">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Kosong
                                    </span>
                                @elseif($table->status == 'terisi')
                                    <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                        style="background-color: #ffebee; color: #c62828;">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                            </path>
                                        </svg>
                                        Terisi
                                    </span>
                                @else
                                    <span class="px-4 py-2 text-sm font-semibold rounded-full"
                                        style="background-color: #fff3e0; color: #e65100;">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Reserved
                                    </span>
                                @endif
                            </div>

                            <!-- Capacity -->
                            <div class="flex items-center justify-center gap-2" style="color: var(--color-text);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                                <span class="font-medium">Kapasitas: {{ $table->capacity }} orang</span>
                            </div>

                            <!-- Barcode ID -->
                            <div class="text-center">
                                <p class="text-xs font-mono" style="color: var(--color-text); opacity: 0.5;">
                                    {{ $table->barcode }}</p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2 pt-2">
                                <!-- Toggle Status Button -->
                                <form action="{{ route('admin.tables.toggle-status', $table) }}" method="POST"
                                    class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg font-medium transition-all duration-200 {{ $table->status === 'kosong' ? 'hover:bg-red-50' : 'hover:bg-green-50' }}"
                                        style="{{ $table->status === 'kosong' ? 'background-color: #ffebee; color: #c62828;' : 'background-color: #e8f5e9; color: #2e7d32;' }}"
                                        title="{{ $table->status === 'kosong' ? 'Ubah ke Terisi' : 'Ubah ke Kosong' }}">
                                        @if ($table->status === 'kosong')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                </path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </form>

                                <a href="{{ route('admin.tables.edit', $table) }}"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg font-medium transition-all duration-200 hover:bg-blue-50"
                                    style="background-color: #e3f2fd; color: #1565c0;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                    Edit
                                </a>

                                <a href="{{ route('admin.tables.print-barcode', $table) }}" target="_blank"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg font-medium transition-all duration-200 hover:bg-gray-100"
                                    style="background-color: #f5f5f5; color: var(--color-text);">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                        </path>
                                    </svg>
                                    Print
                                </a>

                                <form action="{{ route('admin.tables.destroy', $table) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus meja ini?')"
                                        class="p-2 rounded-lg transition-colors hover:bg-red-50"
                                        style="color: #f44336;" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm p-16 text-center border" style="border-color: #e5e5e5;">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4"
                        style="background-color: #f5f5f5;">
                        <svg class="w-10 h-10" style="color: var(--color-text); opacity: 0.3;" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold mb-1" style="color: var(--color-text);">Belum Ada Meja</p>
                    <p class="text-sm mb-4" style="color: var(--color-text); opacity: 0.6;">Tambahkan meja pertama
                        untuk memulai</p>
                    <a href="{{ route('admin.tables.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Tambah Meja
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
