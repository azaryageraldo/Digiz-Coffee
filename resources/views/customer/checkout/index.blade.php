<x-customer-layout title="Checkout" active="cart">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold mb-2" style="color: var(--color-primary);">Checkout</h1>
            <p class="text-gray-600">Lengkapi data Anda untuk melanjutkan pembayaran</p>
        </div>

        <form action="{{ route('customer.checkout.process') }}" method="POST"
            class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            <!-- Left Column - Customer Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Customer Information Card -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h2 class="text-xl font-bold mb-4" style="color: var(--color-primary);">Informasi Pelanggan</h2>

                    <div class="space-y-4">
                        <!-- Name -->
                        <div>
                            <label for="customer_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="customer_name" name="customer_name" required
                                value="{{ old('customer_name') }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('customer_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="customer_phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                No. Telepon <span class="text-gray-400 text-xs">(Opsional)</span>
                            </label>
                            <input type="tel" id="customer_phone" name="customer_phone"
                                value="{{ old('customer_phone') }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all"
                                placeholder="08xxxxxxxxxx">
                            @error('customer_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email (Optional) -->
                        <div>
                            <label for="customer_email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email <span class="text-gray-400 text-xs">(Opsional)</span>
                            </label>
                            <input type="email" id="customer_email" name="customer_email"
                                value="{{ old('customer_email') }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all"
                                placeholder="email@example.com">
                            @error('customer_email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Table Number (Read-only) -->
                        <div>
                            <label for="table_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                No. Meja
                            </label>
                            <input type="text" id="table_number" value="Meja {{ $tableNumber }}" readonly
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 cursor-not-allowed">
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                                Catatan Pesanan <span class="text-gray-400 text-xs">(Opsional)</span>
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all resize-none"
                                placeholder="Contoh: Mohon segera diproses, saya terburu-buru">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-6">
                    <h2 class="text-xl font-bold mb-4" style="color: var(--color-primary);">Ringkasan Pesanan</h2>

                    <!-- Cart Items -->
                    <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                        @foreach ($cartItems as $item)
                            <div class="flex gap-3 pb-3 border-b border-gray-100">
                                @if ($item['menu']->image)
                                    <img src="{{ Storage::url($item['menu']->image) }}"
                                        alt="{{ $item['menu']->name }}"
                                        class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
                                @else
                                    <div
                                        class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-sm text-gray-900 truncate">{{ $item['menu']->name }}
                                    </h3>
                                    <p class="text-xs text-gray-500">{{ $item['quantity'] }}x Rp
                                        {{ number_format($item['menu']->price, 0, ',', '.') }}</p>
                                    @if ($item['note'])
                                        <p class="text-xs text-gray-400 italic mt-1">{{ $item['note'] }}</p>
                                    @endif
                                    <p class="text-sm font-bold mt-1" style="color: var(--color-accent);">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Price Summary -->
                    <div class="space-y-2 py-4 border-t border-gray-200">
                        <div class="flex justify-between text-lg font-bold">
                            <span style="color: var(--color-primary);">Total Pembayaran</span>
                            <span style="color: var(--color-accent);">Rp
                                {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full py-4 rounded-xl font-bold text-white shadow-lg hover:shadow-xl active:scale-[0.98] transition-all flex items-center justify-center gap-2 text-lg"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        Bayar Sekarang
                    </button>

                    <p class="text-xs text-center text-gray-500 mt-3">
                        Dengan melanjutkan, Anda menyetujui syarat dan ketentuan kami
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-customer-layout>
