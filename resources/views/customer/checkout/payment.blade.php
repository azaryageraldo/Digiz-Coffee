<x-customer-layout title="Pembayaran">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full text-center">
            <!-- Loading Icon -->
            <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center animate-pulse"
                style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                <svg class="w-12 h-12" style="color: var(--color-accent);" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold mb-3" style="color: var(--color-primary);">Memproses Pembayaran</h1>
            <p class="text-gray-600 mb-8">Mohon tunggu, kami sedang menyiapkan halaman pembayaran Anda...</p>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="space-y-3 text-sm text-left">
                    <p class="text-gray-700">✓ Pesanan telah dibuat</p>
                    <p class="text-gray-700">✓ Menghubungkan ke payment gateway...</p>
                    <p class="text-gray-700 font-semibold" style="color: var(--color-accent);">
                        No. Pesanan: #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
            </div>

            <p class="text-xs text-gray-500">
                Jika halaman pembayaran tidak muncul, silakan klik tombol di bawah
            </p>
            <button id="pay-button" class="mt-4 py-3 px-8 rounded-xl font-semibold text-white transition-all"
                style="background: linear-gradient(135deg, var(--color-accent) 0%, #D98C15 100%);">
                Buka Halaman Pembayaran
            </button>
        </div>
    </div>

    <!-- Midtrans Snap Script -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script type="text/javascript">
        // Snap token from backend
        var snapToken = '{{ $snapToken }}';

        // Auto-trigger payment popup when page loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                payWithMidtrans();
            }, 1000);
        });

        // Manual trigger
        document.getElementById('pay-button').addEventListener('click', function() {
            payWithMidtrans();
        });

        function payWithMidtrans() {
            window.snap.pay(snapToken, {
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    window.location.href = '{{ route('payment.finish') }}?order_id=' + result.order_id;
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    window.location.href = '{{ route('payment.unfinish') }}?order_id=' + result.order_id;
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    window.location.href = '{{ route('payment.error') }}?order_id=' + result.order_id;
                },
                onClose: function() {
                    console.log('Payment popup closed');
                    alert('Anda menutup halaman pembayaran. Silakan selesaikan pembayaran untuk melanjutkan.');
                }
            });
        }
    </script>
</x-customer-layout>
