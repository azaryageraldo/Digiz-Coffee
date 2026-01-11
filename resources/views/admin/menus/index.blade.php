<x-admin-layout title="Kelola Menu">
    <!-- Breadcrumb in Header -->
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Kelola Menu']]" />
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
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                            Daftar Menu
                        </h3>
                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                            Kelola menu kafe Anda dengan mudah
                        </p>
                    </div>
                    <a href="{{ route('admin.menus.create') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl hover:scale-105"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Tambah Menu
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total Menu</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $menus->total() }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <form method="GET" action="{{ route('admin.menus.index') }}"
                class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Cari Menu
                    </label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama menu..."
                        class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                        Kategori
                    </label>
                    <select name="category"
                        class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Status
                    </label>
                    <select name="status"
                        class="w-full px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia
                        </option>
                        <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        Filter
                    </button>
                    <a href="{{ route('admin.menus.index') }}"
                        class="px-4 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Menu Grid/Table -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e5e5e5;">
            @if ($menus->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #fafafa;">
                            <tr class="border-b" style="border-color: #e5e5e5;">
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Gambar</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Nama Menu</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Harga</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider"
                                    style="color: var(--color-text); opacity: 0.7;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $menu)
                                <tr class="border-b hover:bg-gray-50 transition-colors"
                                    style="border-color: #e5e5e5;">
                                    <td class="px-6 py-4">
                                        @if ($menu->image)
                                            <img src="{{ Storage::url($menu->image) }}" alt="{{ $menu->name }}"
                                                class="w-16 h-16 rounded-lg object-cover shadow-sm">
                                        @else
                                            <div class="w-16 h-16 rounded-lg flex items-center justify-center"
                                                style="background-color: #f5f5f5;">
                                                <svg class="w-8 h-8" style="color: var(--color-text); opacity: 0.3;"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold" style="color: var(--color-text);">
                                            {{ $menu->name }}</p>
                                        @if ($menu->description)
                                            <p class="text-sm mt-1" style="color: var(--color-text); opacity: 0.6;">
                                                {{ Str::limit($menu->description, 50) }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                            style="background-color: #e3f2fd; color: #1565c0;">
                                            {{ $menu->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold" style="color: var(--color-accent);">Rp
                                            {{ number_format($menu->price, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.menus.toggle-status', $menu) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 text-xs font-semibold rounded-full transition-all duration-200 hover:shadow-md"
                                                style="background-color: {{ $menu->status === 'tersedia' ? 'var(--color-success)' : '#ef5350' }}; color: white;">
                                                {{ ucfirst($menu->status) }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <!-- Detail Button -->
                                            <button type="button"
                                                @click="$dispatch('open-detail-modal', { id: 'detail-menu-{{ $menu->id }}' })"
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
                                            <a href="{{ route('admin.menus.edit', $menu) }}"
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
                                                @click="$dispatch('open-delete-modal', { id: 'delete-menu-{{ $menu->id }}' })"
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
                                        <x-admin.detail-modal id="detail-menu-{{ $menu->id }}">
                                            <div class="space-y-6">
                                                <!-- Header -->
                                                <div class="text-center pb-4 border-b" style="border-color: #e5e5e5;">
                                                    <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center"
                                                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388e3c 100%);">
                                                        <svg class="w-8 h-8 text-white" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                            </path>
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                    <h3 class="text-2xl font-bold"
                                                        style="color: var(--color-primary);">Detail Menu</h3>
                                                </div>

                                                <!-- Image -->
                                                @if ($menu->image)
                                                    <div class="flex justify-center">
                                                        <img src="{{ Storage::url($menu->image) }}"
                                                            alt="{{ $menu->name }}"
                                                            class="w-64 h-64 rounded-xl object-cover shadow-lg">
                                                    </div>
                                                @else
                                                    <div class="flex justify-center">
                                                        <div class="w-64 h-64 rounded-xl flex items-center justify-center"
                                                            style="background-color: #f5f5f5;">
                                                            <svg class="w-24 h-24"
                                                                style="color: var(--color-text); opacity: 0.3;"
                                                                fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                @endif

                                                <!-- Details -->
                                                <div class="space-y-4">
                                                    <div>
                                                        <label class="block text-sm font-semibold mb-1"
                                                            style="color: var(--color-text); opacity: 0.6;">Nama
                                                            Menu</label>
                                                        <p class="text-lg font-bold"
                                                            style="color: var(--color-primary);">{{ $menu->name }}
                                                        </p>
                                                    </div>

                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="block text-sm font-semibold mb-1"
                                                                style="color: var(--color-text); opacity: 0.6;">Kategori</label>
                                                            <span
                                                                class="inline-block px-3 py-1 text-sm font-semibold rounded-full"
                                                                style="background-color: #e3f2fd; color: #1565c0;">
                                                                {{ $menu->category->name }}
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-semibold mb-1"
                                                                style="color: var(--color-text); opacity: 0.6;">Status</label>
                                                            <span
                                                                class="inline-block px-3 py-1 text-sm font-semibold rounded-full"
                                                                style="background-color: {{ $menu->status === 'tersedia' ? 'var(--color-success)' : '#ef5350' }}; color: white;">
                                                                {{ ucfirst($menu->status) }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-semibold mb-1"
                                                            style="color: var(--color-text); opacity: 0.6;">Harga</label>
                                                        <p class="text-2xl font-bold"
                                                            style="color: var(--color-accent);">Rp
                                                            {{ number_format($menu->price, 0, ',', '.') }}</p>
                                                    </div>

                                                    @if ($menu->description)
                                                        <div>
                                                            <label class="block text-sm font-semibold mb-1"
                                                                style="color: var(--color-text); opacity: 0.6;">Deskripsi</label>
                                                            <p class="text-sm" style="color: var(--color-text);">
                                                                {{ $menu->description }}</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </x-admin.detail-modal>

                                        <!-- Delete Modal -->
                                        <x-admin.delete-modal id="delete-menu-{{ $menu->id }}" title="Hapus Menu"
                                            message="Apakah Anda yakin ingin menghapus menu '{{ $menu->name }}'? Data yang sudah dihapus tidak dapat dikembalikan." />
                                        <form id="delete-form-{{ $menu->id }}"
                                            action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                                            class="hidden"
                                            @confirm-delete.window="if ($event.detail.id === 'delete-menu-{{ $menu->id }}') $el.submit()">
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
                @if ($menus->hasPages())
                    <div class="px-6 py-4 border-t" style="border-color: #e5e5e5;">
                        {{ $menus->links() }}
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
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold mb-1" style="color: var(--color-text);">Belum Ada Menu</p>
                        <p class="text-sm mb-4" style="color: var(--color-text); opacity: 0.6;">Tambahkan menu pertama
                            Anda sekarang</p>
                        <a href="{{ route('admin.menus.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl"
                            style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Tambah Menu
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
