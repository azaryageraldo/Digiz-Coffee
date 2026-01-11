<x-admin-layout title="Edit Menu">
    <!-- Back Button -->
    <x-slot name="backUrl">{{ route('admin.menus.index') }}</x-slot>

    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Kelola Menu', 'url' => route('admin.menus.index')], ['label' => 'Edit Menu']]" />
    </x-slot>

    <!-- Toast Notifications -->
    @if (session('success'))
        <x-admin.toast type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-admin.toast type="error" :message="session('error')" />
    @endif

    <!-- Centered Form Container -->
    <div class="max-w-3xl mx-auto">
        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8 border" style="border-color: #e5e5e5;">
            <div class="mb-6 text-center">
                <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center"
                    style="background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-1" style="color: var(--color-primary);">
                    Edit Menu
                </h3>
                <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                    Perbarui informasi menu: <span class="font-semibold">{{ $menu->name }}</span>
                </p>
            </div>

            <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data"
                x-data="{ imagePreview: '{{ $menu->image ? Storage::url($menu->image) : null }}' }">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <!-- Nama Menu -->
                    <div>
                        <label for="name" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            Nama Menu <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}"
                            required placeholder="Contoh: Cappuccino"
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

                    <!-- Row: Kategori & Harga -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Kategori -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold mb-2"
                                style="color: var(--color-text);">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select id="category_id" name="category_id" required
                                class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('category_id') border-red-500 @enderror"
                                style="border-color: #e5e5e5; color: var(--color-text);"
                                onfocus="this.style.borderColor='var(--color-accent)'"
                                onblur="this.style.borderColor='#e5e5e5'">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="price" class="block text-sm font-semibold mb-2"
                                style="color: var(--color-text);">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                Harga <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center font-semibold"
                                    style="color: var(--color-text); opacity: 0.6;">
                                    Rp
                                </span>
                                <input type="number" id="price" name="price"
                                    value="{{ old('price', $menu->price) }}" required min="0" step="1000"
                                    placeholder="25000"
                                    class="w-full pl-12 pr-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('price') border-red-500 @enderror"
                                    style="border-color: #e5e5e5; color: var(--color-text);"
                                    onfocus="this.style.borderColor='var(--color-accent)'"
                                    onblur="this.style.borderColor='#e5e5e5'">
                            </div>
                            @error('price')
                                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Deskripsi
                        </label>
                        <textarea id="description" name="description" rows="4" placeholder="Deskripsi singkat tentang menu..."
                            class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none resize-none @error('description') border-red-500 @enderror"
                            style="border-color: #e5e5e5; color: var(--color-text);" onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">{{ old('description', $menu->description) }}</textarea>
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

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" required
                            class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('status') border-red-500 @enderror"
                            style="border-color: #e5e5e5; color: var(--color-text);"
                            onfocus="this.style.borderColor='var(--color-accent)'"
                            onblur="this.style.borderColor='#e5e5e5'">
                            <option value="tersedia"
                                {{ old('status', $menu->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="habis" {{ old('status', $menu->status) == 'habis' ? 'selected' : '' }}>
                                Habis</option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label for="image" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            Gambar Menu
                        </label>
                        <div class="flex flex-col items-center gap-4 p-6 rounded-xl border-2 border-dashed transition-all duration-200"
                            style="border-color: #e5e5e5;">
                            <!-- Preview -->
                            <div x-show="!imagePreview" class="w-32 h-32 rounded-xl flex items-center justify-center"
                                style="background-color: #f5f5f5;">
                                <svg class="w-12 h-12" style="color: var(--color-text); opacity: 0.3;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <img x-show="imagePreview" :src="imagePreview"
                                class="w-32 h-32 rounded-xl object-cover shadow-md">

                            <!-- Upload -->
                            <input type="file" id="image" name="image" accept="image/*" class="hidden"
                                @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => imagePreview = e.target.result; reader.readAsDataURL(file); }">
                            <label for="image"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-medium cursor-pointer transition-all duration-200 hover:shadow-md"
                                style="background-color: #f5f5f5; color: var(--color-text);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>
                                Ganti Gambar
                            </label>
                            <p class="text-xs text-center" style="color: var(--color-text); opacity: 0.6;">
                                Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengganti.
                            </p>
                        </div>
                        @error('image')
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
                            style="background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Menu
                            </span>
                        </button>
                        <a href="{{ route('admin.menus.index') }}"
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
