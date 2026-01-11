@props([
    'striped' => true,
    'hoverable' => true,
])

@php
    $tableClasses = 'min-w-full divide-y divide-gray-200 dark:divide-gray-700';
    $theadClasses = 'bg-gray-50 dark:bg-gray-900';
    $thClasses = 'px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider';
    $tbodyClasses = 'bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700';
    $trClasses = $hoverable ? 'hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors' : '';
    $tdClasses = 'px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100';
@endphp

<div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
    <table class="{{ $tableClasses }}">
        @if (isset($header))
            <thead class="{{ $theadClasses }}">
                {{ $header }}
            </thead>
        @endif

        <tbody class="{{ $tbodyClasses }}">
            {{ $slot }}
        </tbody>

        @if (isset($footer))
            <tfoot class="{{ $theadClasses }}">
                {{ $footer }}
            </tfoot>
        @endif
    </table>
</div>
