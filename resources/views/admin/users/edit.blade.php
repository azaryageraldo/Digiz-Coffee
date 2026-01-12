<x-admin-layout title="Edit User">
    <x-slot name="backUrl">{{ route('admin.users.index') }}</x-slot>

    <x-slot name="breadcrumb">
        <x-admin.breadcrumb :items="[['label' => 'Kelola User', 'url' => route('admin.users.index')], ['label' => 'Edit User']]" />
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm p-8 border" style="border-color: #e5e5e5;">
            <h2 class="text-2xl font-bold mb-6" style="color: var(--color-primary);">Edit User</h2>

            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('name') border-red-500 @enderror"
                        style="border-color: #e5e5e5;" onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('email') border-red-500 @enderror"
                        style="border-color: #e5e5e5;" onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">Nomor
                        Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                        style="border-color: #e5e5e5;" onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        Password Baru
                    </label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('password') border-red-500 @enderror"
                        style="border-color: #e5e5e5;" onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'"
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none"
                        style="border-color: #e5e5e5;" onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'"
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-sm font-semibold mb-2" style="color: var(--color-text);">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <select name="role" required
                        class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none @error('role') border-red-500 @enderror"
                        style="border-color: #e5e5e5;" onfocus="this.style.borderColor='var(--color-accent)'"
                        onblur="this.style.borderColor='#e5e5e5'">
                        <option value="">Pilih Role</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin
                        </option>
                        <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff
                        </option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Permissions -->
                <div>
                    <label class="block text-sm font-semibold mb-3" style="color: var(--color-text);">Permission</label>
                    <div class="p-4 rounded-xl" style="background-color: #fafafa;">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @php
                                $userPermissions = old('permissions', $user->permissions ?? []);
                                $hasPermission = function ($perm) use ($userPermissions) {
                                    return is_array($userPermissions) &&
                                        isset($userPermissions[$perm]) &&
                                        $userPermissions[$perm];
                                };
                            @endphp

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-white transition-colors">
                                <input type="checkbox" name="permissions[]" value="manage_menus"
                                    class="w-5 h-5 rounded border-2 text-orange-500 focus:ring-orange-500"
                                    {{ $hasPermission('manage_menus') ? 'checked' : '' }}>
                                <span class="font-medium" style="color: var(--color-text);">Kelola Menu</span>
                            </label>

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-white transition-colors">
                                <input type="checkbox" name="permissions[]" value="manage_categories"
                                    class="w-5 h-5 rounded border-2 text-orange-500 focus:ring-orange-500"
                                    {{ $hasPermission('manage_categories') ? 'checked' : '' }}>
                                <span class="font-medium" style="color: var(--color-text);">Kelola Kategori</span>
                            </label>

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-white transition-colors">
                                <input type="checkbox" name="permissions[]" value="manage_orders"
                                    class="w-5 h-5 rounded border-2 text-orange-500 focus:ring-orange-500"
                                    {{ $hasPermission('manage_orders') ? 'checked' : '' }}>
                                <span class="font-medium" style="color: var(--color-text);">Kelola Pesanan</span>
                            </label>

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-white transition-colors">
                                <input type="checkbox" name="permissions[]" value="manage_payments"
                                    class="w-5 h-5 rounded border-2 text-orange-500 focus:ring-orange-500"
                                    {{ $hasPermission('manage_payments') ? 'checked' : '' }}>
                                <span class="font-medium" style="color: var(--color-text);">Kelola Pembayaran</span>
                            </label>

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-white transition-colors">
                                <input type="checkbox" name="permissions[]" value="manage_tables"
                                    class="w-5 h-5 rounded border-2 text-orange-500 focus:ring-orange-500"
                                    {{ $hasPermission('manage_tables') ? 'checked' : '' }}>
                                <span class="font-medium" style="color: var(--color-text);">Kelola Meja</span>
                            </label>

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-white transition-colors">
                                <input type="checkbox" name="permissions[]" value="access_reports"
                                    class="w-5 h-5 rounded border-2 text-orange-500 focus:ring-orange-500"
                                    {{ $hasPermission('access_reports') ? 'checked' : '' }}>
                                <span class="font-medium" style="color: var(--color-text);">Akses Laporan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 px-6 py-3 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-md"
                        style="background-color: var(--color-accent);">
                        Update User
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex-1 px-6 py-3 rounded-xl font-medium text-center transition-all duration-200 hover:bg-gray-100"
                        style="background-color: #f5f5f5; color: var(--color-text);">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
