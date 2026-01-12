<x-admin-layout title="Kelola User">
    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Kelola User']]" />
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
            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Total User</p>
                        <p class="text-3xl font-bold" style="color: var(--color-primary);">{{ $totalUsers }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, #2196F3 0%, #1565C0 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Admin</p>
                        <p class="text-3xl font-bold" style="color: var(--color-accent);">{{ $totalAdmins }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm mb-1" style="color: var(--color-text); opacity: 0.6;">Staff</p>
                        <p class="text-3xl font-bold" style="color: var(--color-success);">{{ $totalStaff }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background: linear-gradient(135deg, var(--color-success) 0%, #388E3C 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions & Filter -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border" style="border-color: #e5e5e5;">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                    style="background-color: var(--color-accent);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah User
                </a>

                <!-- Role Filter -->
                <form method="GET" class="flex items-center gap-3">
                    <label class="text-sm font-semibold" style="color: var(--color-text);">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                            </path>
                        </svg>
                        Filter Role:
                    </label>
                    <select name="role" onchange="this.form.submit()"
                        class="px-4 py-2.5 rounded-xl border-2 transition-all duration-200 focus:outline-none font-medium"
                        style="border-color: #e5e5e5; color: var(--color-text);"
                        onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Users Grid -->
        @if ($users->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($users as $user)
                    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden transition-all duration-200 hover:shadow-md"
                        style="border-color: #e5e5e5;">
                        <div class="p-6">
                            <!-- User Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white"
                                        style="background: linear-gradient(135deg, var(--color-primary) 0%, #2d2424 100%);">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold" style="color: var(--color-text);">{{ $user->name }}</h3>
                                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $user->email }}</p>
                                    </div>
                                </div>
                                @if ($user->role == 'admin')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full text-white"
                                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">Admin</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full"
                                        style="background-color: #e3f2fd; color: #1565c0;">Staff</span>
                                @endif
                            </div>

                            <!-- User Info -->
                            <div class="space-y-2 mb-4">
                                @if ($user->phone)
                                    <div class="flex items-center gap-2 text-sm" style="color: var(--color-text);">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                        {{ $user->phone }}
                                    </div>
                                @endif
                                <div class="flex items-center gap-2 text-sm" style="color: var(--color-text);">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                    {{ $user->permissions ? count(array_filter($user->permissions)) : 0 }} Permission
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2 pt-4 border-t" style="border-color: #e5e5e5;">
                                <!-- Detail Button -->
                                <button type="button"
                                    @click="$dispatch('open-detail-modal', { id: 'detail-user-{{ $user->id }}' })"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-green-50"
                                    style="background-color: #e8f5e9; color: #2e7d32;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    Detail
                                </button>

                                <!-- Edit Button -->
                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-blue-50"
                                    style="background-color: #e3f2fd; color: #1565c0;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                    Edit
                                </a>

                                <!-- Delete Button -->
                                <button type="button"
                                    @click="$dispatch('open-delete-modal', { id: 'delete-user-{{ $user->id }}' })"
                                    class="p-2 rounded-lg transition-colors hover:bg-red-50" style="color: #f44336;"
                                    title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Detail Modal -->
                            <x-admin.detail-modal id="detail-user-{{ $user->id }}">
                                <div class="space-y-6">
                                    <!-- Header -->
                                    <div class="text-center pb-4 border-b" style="border-color: #e5e5e5;">
                                        <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center font-bold text-3xl text-white"
                                            style="background: linear-gradient(135deg, var(--color-primary) 0%, #2d2424 100%);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <h3 class="text-2xl font-bold mb-1" style="color: var(--color-primary);">
                                            {{ $user->name }}</h3>
                                        <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                                            {{ $user->email }}</p>
                                    </div>

                                    <!-- User Info -->
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-semibold mb-1"
                                                style="color: var(--color-text); opacity: 0.6;">Role</label>
                                            @if ($user->role == 'admin')
                                                <span
                                                    class="inline-block px-3 py-1 text-sm font-semibold rounded-full text-white"
                                                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">Admin</span>
                                            @else
                                                <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full"
                                                    style="background-color: #e3f2fd; color: #1565c0;">Staff</span>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold mb-1"
                                                style="color: var(--color-text); opacity: 0.6;">Nomor Telepon</label>
                                            <p class="text-sm font-medium" style="color: var(--color-text);">
                                                {{ $user->phone ?? '-' }}</p>
                                        </div>
                                    </div>

                                    <!-- Permissions -->
                                    <div>
                                        <label class="block text-sm font-semibold mb-3"
                                            style="color: var(--color-text);">Hak Akses Permission</label>
                                        @php
                                            $allPermissions = [
                                                'manage_menus' => 'Kelola Menu',
                                                'manage_categories' => 'Kelola Kategori',
                                                'manage_orders' => 'Kelola Pesanan',
                                                'manage_payments' => 'Kelola Pembayaran',
                                                'manage_tables' => 'Kelola Meja',
                                                'access_reports' => 'Akses Laporan',
                                            ];
                                            $userPermissions = $user->permissions ?? [];
                                        @endphp

                                        <div class="grid grid-cols-2 gap-2">
                                            @foreach ($allPermissions as $key => $label)
                                                <div
                                                    class="flex items-center gap-2 p-2 rounded-lg {{ isset($userPermissions[$key]) && $userPermissions[$key] ? 'bg-green-50' : 'bg-gray-50' }}">
                                                    @if (isset($userPermissions[$key]) && $userPermissions[$key])
                                                        <svg class="w-5 h-5 text-green-500 flex-shrink-0"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        <span
                                                            class="text-xs font-semibold text-green-700">{{ $label }}</span>
                                                    @else
                                                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                        <span
                                                            class="text-xs font-medium text-gray-500">{{ $label }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="mt-3 p-3 rounded-lg"
                                            style="background-color: {{ $user->permissions && count(array_filter($user->permissions)) > 0 ? '#e8f5e9' : '#fff3e0' }};">
                                            <p class="text-xs font-semibold"
                                                style="color: {{ $user->permissions && count(array_filter($user->permissions)) > 0 ? '#2e7d32' : '#e65100' }};">
                                                @if ($user->permissions && count(array_filter($user->permissions)) > 0)
                                                    ✓ User memiliki {{ count(array_filter($user->permissions)) }} dari
                                                    {{ count($allPermissions) }} permission
                                                @else
                                                    ⚠ User belum memiliki permission apapun
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </x-admin.detail-modal>

                            <!-- Delete Modal -->
                            <x-admin.delete-modal id="delete-user-{{ $user->id }}" title="Hapus User"
                                message="Apakah Anda yakin ingin menghapus user '{{ $user->name }}'? Data yang sudah dihapus tidak dapat dikembalikan." />
                            <form id="delete-form-{{ $user->id }}"
                                action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden"
                                @confirm-delete.window="if ($event.detail.id === 'delete-user-{{ $user->id }}') $el.submit()">
                                @csrf
                                @method('DELETE')
                            </form>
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
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold mb-1" style="color: var(--color-text);">Belum Ada User</p>
                    <p class="text-sm mb-4" style="color: var(--color-text); opacity: 0.6;">Tambahkan user pertama
                        untuk memulai</p>
                    <a href="{{ route('admin.users.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Tambah User
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
