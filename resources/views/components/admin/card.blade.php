@props([
    'variant' => 'default',
    'title' => null,
])

@php
$variantClasses = [
    'default' => 'bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700',
    'primary' => 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800',
    'success' => 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800',
    'warning' => 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800',
    'danger' => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800',
];

$classes = $variantClasses[$variant] ?? $variantClasses['default'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-lg border shadow-sm ' . $classes]) }}>
    @if($title || isset($header))
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            @if(isset($header))
                {{ $header }}
            @else
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h3>
            @endif
        </div>
    @endif

    <div class="px-6 py-4">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
            {{ $footer }}
        </div>
    @endif
</div>
