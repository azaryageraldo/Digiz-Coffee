<x-customer-layout title="Pembayaran Pending">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full text-center">
            <!-- Pending Icon -->
            <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center"
                style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                <svg class="w-12 h-12" style="color: var(--color-accent);" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold mb-3" style="color: var(--color-primary);">Pembayaran Pending</h1>
            <p class="text-gray-600 mb-8">Pembayaran Anda sedang diproses. Mohon tunggu beberapa saat.</p>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="space-y-3 text-sm text-left">
                    <p class="text-gray-700">Jika Anda sudah melakukan pembayaran, mohon tunggu konfirmasi dari sistem.
                    </p>
                    <p class="text-gray-700">Proses verifikasi biasanya memakan waktu 1-5 menit.</p>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <a href="{{ route('customer.menu.index') }}"
                    class="py-3 px-6 rounded-xl font-semibold text-white text-center transition-all"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                    Kembali ke Menu
                </a>
                <a href="{{ route('customer.orders.history') }}"
                    class="py-3 px-6 rounded-xl font-semibold text-center transition-all border-2"
                    style="border-color: var(--color-accent); color: var(--color-accent);">
                    Cek Status Pesanan
                </a>
            </div>
        </div>
    </div>
</x-customer-layout>
