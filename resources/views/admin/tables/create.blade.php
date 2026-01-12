<x-admin-layout title="Tambah Meja">
    <!-- Back Button -->
    <x-slot name="backUrl">{{ route('admin.tables.index') }}</x-slot>

    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Manajemen Meja', 'url' => route('admin.tables.index')], ['label' => 'Tambah Meja']]" />
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm p-8 border" style="border-color: #e5e5e5;">
            <h2 class="text-2xl font-bold mb-6" style="color: var(--color-primary);">Tambah Meja Baru</h2>

            <form action="{{ route('admin.tables.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Table Number -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                        </svg>
                        Nomor Meja <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="table_number" value="{{ old('table_number') }}" required
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('table_number') border-red-500 @enderror"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'" onblur="this.style.borderColor='#e5e5e5'"
                        placeholder="Contoh: 01, 02, A1, B2">
                    @error('table_number')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs" style="color: var(--color-text); opacity: 0.6;">Barcode akan otomatis dibuat
                        saat menyimpan</p>
                </div>

                <!-- Capacity -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        Kapasitas <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="capacity" value="{{ old('capacity', 4) }}" min="1" max="20"
                        required
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('capacity') border-red-500 @enderror"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'" onblur="this.style.borderColor='#e5e5e5'"
                        placeholder="Jumlah kursi">
                    @error('capacity')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('status') border-red-500 @enderror"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                        <option value="kosong" {{ old('status') == 'kosong' ? 'selected' : '' }}>Kosong</option>
                        <option value="reserved" {{ old('status') == 'reserved' ? 'selected' : '' }}>Reserved</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 px-6 py-3 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        Simpan Meja
                    </button>
                    <a href="{{ route('admin.tables.index') }}"
                        class="flex-1 px-6 py-3 rounded-xl font-medium text-center transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
