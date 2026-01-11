@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span
                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg cursor-not-allowed"
                    style="background-color: #f5f5f5; color: var(--color-text); opacity: 0.5;">
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 hover:shadow-md"
                    style="background-color: #f5f5f5; color: var(--color-text);">
                    Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium rounded-lg transition-all duration-200 hover:shadow-md"
                    style="background-color: #f5f5f5; color: var(--color-text);">
                    Next
                </a>
            @else
                <span
                    class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium rounded-lg cursor-not-allowed"
                    style="background-color: #f5f5f5; color: var(--color-text); opacity: 0.5;">
                    Next
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm" style="color: var(--color-text); opacity: 0.7;">
                    Showing
                    <span class="font-semibold" style="color: var(--color-text);">{{ $paginator->firstItem() }}</span>
                    to
                    <span class="font-semibold" style="color: var(--color-text);">{{ $paginator->lastItem() }}</span>
                    of
                    <span class="font-semibold" style="color: var(--color-text);">{{ $paginator->total() }}</span>
                    results
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex rounded-xl shadow-sm gap-1">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="Previous">
                            <span
                                class="relative inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg cursor-not-allowed"
                                style="background-color: #f5f5f5; color: var(--color-text); opacity: 0.5;"
                                aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="relative inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 hover:shadow-md"
                            style="background-color: #f5f5f5; color: var(--color-text);" aria-label="Previous">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span
                                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg cursor-default"
                                    style="background-color: #f5f5f5; color: var(--color-text);">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span
                                            class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-white rounded-lg shadow-md"
                                            style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 hover:shadow-md"
                                        style="background-color: #f5f5f5; color: var(--color-text);"
                                        aria-label="Go to page {{ $page }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="relative inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 hover:shadow-md"
                            style="background-color: #f5f5f5; color: var(--color-text);" aria-label="Next">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="Next">
                            <span
                                class="relative inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg cursor-not-allowed"
                                style="background-color: #f5f5f5; color: var(--color-text); opacity: 0.5;"
                                aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
