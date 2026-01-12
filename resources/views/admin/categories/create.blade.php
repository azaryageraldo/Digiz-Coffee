<x-admin-layout title="Tambah Kategori Baru">
    <!-- Back Button -->
    <x-slot name="backUrl">{{ route('admin.categories.index') }}</x-slot>

    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[
            ['label' => 'Kelola Kategori', 'url' => route('admin.categories.index')],
            ['label' => 'Tambah Kategori'],
        ]" />
    </x-slot>

    <!-- Toast Notifications -->
    @if (session('success'))
        <x-admin.toast type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-admin.toast type="error" :message="session('error')" />
    @endif

    <!-- Centered Form Container -->
    <div class="max-w-2xl mx-auto">
        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8 border" style="border-color: #e5e5e5;">
            <div class="mb-6 text-center">
                <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-1" style="color: var(--color-primary);">
                    Tambah Kategori Baru
                </h3>
                <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                    Isi form di bawah untuk menambahkan kategori baru
                </p>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="space-y-5">
                    <!-- Nama Kategori -->
                    <div>
                        <label for="name" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Makanan"
                            class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('name') border-red-500 @enderror"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Deskripsi
                        </label>
                        <textarea id="description" name="description" rows="4" placeholder="Deskripsi singkat tentang kategori..."
                            class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none resize-none @error('description') border-red-500 @enderror"
                            style="border-color: #e5e5e5; color: var(--color-text);" onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                            class="flex-1 px-8 py-3.5 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl hover:scale-105"
                            style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan Kategori
                            </span>
                        </button>
                        <a href="{{ route('admin.categories.index') }}"
                            class="flex-1 px-8 py-3.5 rounded-xl font-medium text-center transition-all duration-200 hover:bg-gray-100"
                            style="background-color: #f5f5f5; color: var(--color-text);">
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
