<x-customer-layout title="Pembayaran Gagal">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full text-center">
            <!-- Error Icon -->
            <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center"
                style="background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);">
                <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold mb-3" style="color: var(--color-primary);">Pembayaran Gagal</h1>
            <p class="text-gray-600 mb-8">Maaf, terjadi kesalahan saat memproses pembayaran Anda.</p>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="space-y-3 text-sm text-left">
                    <p class="font-semibold text-gray-900">Kemungkinan penyebab:</p>
                    <ul class="list-disc list-inside text-gray-700 space-y-1">
                        <li>Saldo tidak mencukupi</li>
                        <li>Koneksi internet terputus</li>
                        <li>Pembayaran dibatalkan</li>
                        <li>Waktu pembayaran habis</li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <a href="{{ route('customer.cart.index') }}"
                    class="py-3 px-6 rounded-xl font-semibold text-white text-center transition-all"
                    style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                    Coba Lagi
                </a>
                <a href="{{ route('customer.menu.index') }}"
                    class="py-3 px-6 rounded-xl font-semibold text-center transition-all border-2"
                    style="border-color: var(--color-accent); color: var(--color-accent);">
                    Kembali ke Menu
                </a>
            </div>
        </div>
    </div>
</x-customer-layout>
