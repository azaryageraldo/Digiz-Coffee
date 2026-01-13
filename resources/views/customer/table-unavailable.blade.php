<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digiz Coffee & Eatery</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: #3E2723;
            --color-accent: #F4A024;
            --color-background: #FFFBF5;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4" style="background-color: #ffffff;">

    <div class="max-w-md w-full">
        <!-- Logo & Brand -->
        <div class="text-center mb-8">
            <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden border-3 shadow-lg"
                style="border: 3px solid var(--color-accent);">
                <img src="{{ asset('logo.jpg') }}" alt="Digiz Coffee" class="w-full h-full object-cover">
            </div>
            <h1 class="text-3xl font-bold mb-1" style="color: var(--color-primary);">
                DIGIZ COFFEE
            </h1>
            <p class="text-gray-500 font-light">& Eatery</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-lg border-2 overflow-hidden" style="border-color: #f5f5f5;">

            <!-- Icon & Title -->
            <div class="text-center px-6 pt-8 pb-6">
                @if (session('table_status'))
                    <!-- Error State -->
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center"
                        style="background-color: #ffebee;">
                        <svg class="w-8 h-8" style="color: #c62828;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold mb-2" style="color: var(--color-primary);">Meja Tidak Tersedia</h2>
                    @if (session('table_status') === 'terisi')
                        <p class="text-gray-600 text-sm">
                            Meja <span class="font-bold"
                                style="color: var(--color-accent);">{{ session('table_number') }}</span> sedang terisi
                        </p>
                    @elseif (session('table_status') === 'reservasi')
                        <p class="text-gray-600 text-sm">
                            Meja <span class="font-bold"
                                style="color: var(--color-accent);">{{ session('table_number') }}</span> sudah
                            direservasi
                        </p>
                    @endif
                @else
                    <!-- Welcome State -->
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center"
                        style="background-color: #FFF3E0;">
                        <svg class="w-8 h-8" style="color: var(--color-accent);" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold mb-2" style="color: var(--color-primary);">Selamat Datang!</h2>
                    @if (session('error'))
                        <p class="text-gray-600 text-sm">{{ session('error') }}</p>
                    @elseif (session('info'))
                        <p class="text-gray-600 text-sm">{{ session('info') }}</p>
                    @elseif (session('success'))
                        <p class="text-gray-600 text-sm">{{ session('success') }}</p>
                    @else
                        <p class="text-gray-600 text-sm">Scan QR Code untuk memulai memesan</p>
                    @endif
                @endif
            </div>

            <!-- Divider -->
            <div class="px-6">
                <div class="border-t" style="border-color: #f5f5f5;"></div>
            </div>

            <!-- Instructions -->
            <div class="px-6 py-6">
                <div class="space-y-3">
                    @if (session('table_status'))
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">1</div>
                            <p class="text-sm text-gray-700">Pilih meja lain yang tersedia</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">2</div>
                            <p class="text-sm text-gray-700">Scan QR Code pada meja yang kosong</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">3</div>
                            <p class="text-sm text-gray-700">Nikmati menu favorit Anda</p>
                        </div>
                    @else
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">1</div>
                            <p class="text-sm text-gray-700">Scan QR Code di meja Anda</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">2</div>
                            <p class="text-sm text-gray-700">Pilih menu favorit</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">3</div>
                            <p class="text-sm text-gray-700">Tambahkan ke keranjang</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white mt-0.5"
                                style="background-color: var(--color-accent);">4</div>
                            <p class="text-sm text-gray-700">Lakukan pembayaran</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- QR Illustration -->
            <div class="px-6 pb-8">
                <div class="rounded-xl p-6 text-center" style="background-color: #FAF8F5;">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-xl mb-3"
                        style="background-color: var(--color-primary);">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                    </div>
                    <p class="font-semibold mb-1" style="color: var(--color-primary);">Scan QR Code</p>
                    <p class="text-xs text-gray-500">Temukan di meja Anda</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-6 text-center">
            <p class="text-gray-400 text-xs">
                © {{ date('Y') }} Digiz Coffee & Eatery
            </p>
        </div>
    </div>

</body>

</html>
