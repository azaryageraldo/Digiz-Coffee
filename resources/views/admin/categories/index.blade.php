<x-admin-layout title="Kelola Kategori">
    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Kelola Kategori']]" />
    </x-slot>

    <!-- Toast Notifications -->
    @if (session('success'))
        <x-admin.toast type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-admin.toast type="error" :message="session('error')" />
    @endif

    <div class="space-y-6">
        <!-- Header Card with Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Header -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold mb-1 flex items-center gap-2" style="color: var(--color-primary);">
                            <svg class="w-7 h-7" style="color: var(--color-accent);" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            Daftar Kategori
                        </h3>
                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                            Kelola kategori menu kafe Anda
                        </p>
                    </div>
                    <a href="{{ route('admin.categories.create') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl hover:scale-105"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Tambah Kategori
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Kategori</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $categories->total() }}
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Cari Kategori
                    </label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama kategori..."
                        class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        Filter
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                        class="px-6 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Categories Table -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            @if ($categories->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Nama Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Deskripsi</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Jumlah Menu</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr class="border-b hover:bg-gray-50 transition-colors" style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-text);">{{ $category->name }}
                                        </p>
                                        <p class="text-xs mt-0.5" style="color: var(--color-text); opacity: 0.5;">
                                            {{ $category->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($category->description)
                                            <p class="text-sm" style="color: var(--color-text); opacity: 0.7;">
                                                {{ Str::limit($category->description, 50) }}
                                            </p>
                                        @else
                                            <span class="text-sm italic"
                                                style="color: var(--color-text); opacity: 0.4;">Tidak ada
                                                deskripsi</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-sm font-semibold rounded-full"
                                            style="background-color: #e3f2fd; color: #1565c0;">
                                            {{ $category->menus_count }} Menu
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <!-- Detail Button -->
                                            <button type="button"
                                                @click="$dispatch('open-detail-modal', { id: 'detail-category-{{ $category->id }}' })"
                                                class="p-2 rounded-lg transition-colors hover:bg-green-50"
                                                style="color: var(--color-success);" title="Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                                class="p-2 rounded-lg transition-colors hover:bg-blue-50"
                                                style="color: #42a5f5;" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </a>

                                            <!-- Delete Button -->
                                            <button type="button"
                                                @click="$dispatch('open-delete-modal', { id: 'delete-category-{{ $category->id }}' })"
                                                class="p-2 rounded-lg transition-colors hover:bg-red-50"
                                                style="color: #ef5350;" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Detail Modal -->
                                        <x-admin.detail-modal id="detail-category-{{ $category->id }}">
                                            <div class="space-y-6">
                                                <!-- Header -->
                                                <div class="text-center pb-4 border-b" style="border-color: #e5e5e5;">
                                                    <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center"
                                                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388e3c 100%);">
                                                        <svg class="w-8 h-8 text-white" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                    <h3 class="text-2xl font-bold"
                                                        style="color: var(--color-primary);">Detail Kategori</h3>
                                                </div>

                                                <!-- Details -->
                                                <div class="space-y-4">
                                                    <div>
                                                        <label class="block text-sm font-semibold mb-1"
                                                            style="color: var(--color-text); opacity: 0.6;">Nama
                                                            Kategori</label>
                                                        <p class="text-lg font-bold"
                                                            style="color: var(--color-primary);">{{ $category->name }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-semibold mb-1"
                                                            style="color: var(--color-text); opacity: 0.6;">Slug</label>
                                                        <p class="text-sm font-mono px-3 py-1 rounded-lg inline-block"
                                                            style="background-color: #f5f5f5; color: var(--color-text);">
                                                            {{ $category->slug }}</p>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-semibold mb-1"
                                                            style="color: var(--color-text); opacity: 0.6;">Jumlah
                                                            Menu</label>
                                                        <span
                                                            class="inline-block px-4 py-2 text-lg font-semibold rounded-full"
                                                            style="background-color: #e3f2fd; color: #1565c0;">
                                                            {{ $category->menus_count }} Menu
                                                        </span>
                                                    </div>

                                                    @if ($category->description)
                                                        <div>
                                                            <label class="block text-sm font-semibold mb-1"
                                                                style="color: var(--color-text); opacity: 0.6;">Deskripsi</label>
                                                            <p class="text-sm" style="color: var(--color-text);">
                                                                {{ $category->description }}</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </x-admin.detail-modal>

                                        <!-- Delete Modal -->
                                        <x-admin.delete-modal id="delete-category-{{ $category->id }}"
                                            title="Hapus Kategori"
                                            message="Apakah Anda yakin ingin menghapus kategori '{{ $category->name }}'? {{ $category->menus_count > 0 ? 'Kategori ini masih memiliki ' . $category->menus_count . ' menu dan tidak dapat dihapus!' : 'Data yang sudah dihapus tidak dapat dikembalikan.' }}" />
                                        <form id="delete-form-{{ $category->id }}"
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            method="POST" class="hidden"
                                            @confirm-delete.window="if ($event.detail.id === 'delete-category-{{ $category->id }}') $el.submit()">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($categories->hasPages())
                    <div class="px-6 py-4 border-t" style="border-color: #e5e5e5;">
                        {{ $categories->links() }}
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
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold mb-1" style="color: var(--color-text);">Belum Ada Kategori</p>
                        <p class="text-sm mb-4" style="color: var(--color-text); opacity: 0.6;">Tambahkan kategori
                            pertama Anda sekarang</p>
                        <a href="{{ route('admin.categories.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl"
                            style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Tambah Kategori
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
