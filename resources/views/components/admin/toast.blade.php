@props(['type' => 'success', 'message' => ''])

@php
    $styles = [
        'success' => [
            'bg' => 'background: linear-gradient(135deg, var(--color-success) 0%, #388e3c 100%);',
            'icon' =>
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
        'error' => [
            'bg' => 'background: linear-gradient(135deg, #ef5350 0%, #c62828 100%);',
            'icon' =>
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
        'warning' => [
            'bg' => 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);',
            'icon' =>
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>',
        ],
        'info' => [
            'bg' => 'background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);',
            'icon' =>
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
    ];

    $style = $styles[$type] ?? $styles['info'];
@endphp

<!-- Toast Notification -->
<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
    x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full opacity-0"
    x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition ease-in duration-200 transform"
    x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
    class="fixed top-20 right-6 z-50 flex items-center gap-3 px-6 py-4 rounded-xl shadow-2xl text-white min-w-[320px] max-w-md"
    style="{{ $style['bg'] }}">

    <!-- Icon -->
    <div class="flex-shrink-0">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            {!! $style['icon'] !!}
        </svg>
    </div>

    <!-- Message -->
    <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold">
            {{ $message }}
        </p>
    </div>

    <!-- Close Button -->
    <button @click="show = false" class="flex-shrink-0 p-1 rounded-lg hover:bg-white/20 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>
