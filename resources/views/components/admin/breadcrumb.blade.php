@props(['items' => []])

<!-- Simple Breadcrumb Component -->
<nav class="flex items-center gap-2 text-sm">
    <a href="{{ route('dashboard') }}" class="transition-colors hover:underline"
        style="color: var(--color-accent); font-weight: 500;">
        Dashboard
    </a>

    @foreach ($items as $item)
        <span style="color: var(--color-text); opacity: 0.4;">›</span>

        @if (isset($item['url']))
            <a href="{{ $item['url'] }}" class="transition-colors hover:underline"
                style="color: var(--color-text); opacity: 0.7;">
                {{ $item['label'] }}
            </a>
        @else
            <span style="color: var(--color-primary); font-weight: 600;">
                {{ $item['label'] }}
            </span>
        @endif
    @endforeach
</nav>
