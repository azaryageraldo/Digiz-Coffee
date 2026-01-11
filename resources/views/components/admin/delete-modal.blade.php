@props([
    'id' => 'deleteModal',
    'title' => 'Konfirmasi Hapus',
    'message' => 'Apakah Anda yakin ingin menghapus data ini?',
])

<!-- Delete Confirmation Modal -->
<div x-data="{ show: false }" @open-delete-modal.window="if ($event.detail.id === '{{ $id }}') show = true"
    x-show="show" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">

    <!-- Backdrop -->
    <div x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="show = false">
    </div>

    <!-- Modal -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div x-show="show" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6" @click.stop>

            <!-- Icon -->
            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full"
                style="background-color: #ffebee;">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
            </div>

            <!-- Title -->
            <h3 class="text-xl font-bold text-center mb-2" style="color: var(--color-primary);">
                {{ $title }}
            </h3>

            <!-- Message -->
            <p class="text-center mb-6" style="color: var(--color-text); opacity: 0.7;">
                {{ $message }}
            </p>

            <!-- Actions -->
            <div class="flex gap-3">
                <button @click="show = false" type="button"
                    class="flex-1 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 hover:bg-gray-100"
                    style="background-color: #f5f5f5; color: var(--color-text);">
                    Batal
                </button>
                <button type="button" @click="$dispatch('confirm-delete', { id: '{{ $id }}' }); show = false"
                    class="flex-1 px-4 py-2.5 rounded-xl font-medium text-white transition-all duration-200 hover:shadow-lg"
                    style="background: linear-gradient(135deg, #ef5350 0%, #c62828 100%);">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
