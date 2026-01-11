<!-- Modern Header with Breadcrumb & Back Button -->
<header class="bg-white shadow-sm border-b sticky top-0 z-30" style="border-color: #e5e5e5;">
    <div class="px-4 md:px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Left Side: Back Button, Toggle & Breadcrumb -->
            <div class="flex items-center gap-4">
                <!-- Back Button (if has backUrl) -->
                @if (isset($backUrl))
                    <a href="{{ $backUrl }}" class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
                        style="color: var(--color-text);" title="Kembali">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                @endif

                <!-- Sidebar Toggle Button -->
                @if (isset($toggleButton))
                    {{ $toggleButton }}
                @endif

                <!-- Breadcrumb -->
                <div>
                    @if (isset($breadcrumb))
                        {{ $breadcrumb }}
                    @else
                        <h2 class="text-xl md:text-2xl font-bold" style="color: var(--color-primary);">
                            {{ $slot }}
                        </h2>
                    @endif
                </div>
            </div>

            <!-- Right Side: Actions & User -->
            <div class="flex items-center gap-2 md:gap-3">
                <!-- Quick Actions -->
                <button
                    class="p-2 md:p-2.5 rounded-xl hover:bg-gray-100 transition-all duration-200 relative group hidden sm:block">
                    <svg class="w-5 h-5" style="color: var(--color-text);" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                <!-- Notifications -->
                <button class="relative p-2 md:p-2.5 rounded-xl hover:bg-gray-100 transition-all duration-200 group">
                    <svg class="w-5 h-5" style="color: var(--color-text);" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full ring-2 ring-white"
                        style="background-color: var(--color-accent);"></span>
                </button>

                <!-- Divider - Hidden on mobile -->
                <div class="w-px h-8 bg-gray-200 hidden md:block"></div>

                <!-- User Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center gap-2 md:gap-3 px-2 md:px-3 py-2 rounded-xl hover:bg-gray-50 transition-all duration-200">
                        <div class="w-8 h-8 md:w-9 md:h-9 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-md"
                            style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="text-left hidden lg:block">
                            <p class="text-sm font-semibold" style="color: var(--color-text);">
                                {{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">Administrator</p>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200 hidden md:block"
                            :class="{ 'rotate-180': open }" style="color: var(--color-text);" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border py-2 z-50"
                        style="border-color: #e5e5e5;">

                        <div class="px-4 py-3 border-b" style="border-color: #e5e5e5;">
                            <p class="text-sm font-semibold" style="color: var(--color-text);">
                                {{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs mt-0.5" style="color: var(--color-text); opacity: 0.6;">
                                {{ auth()->user()->email ?? 'admin@example.com' }}</p>
                        </div>

                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-sm">Profile Saya</span>
                        </a>

                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors"
                            style="color: var(--color-text);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-sm">Pengaturan</span>
                        </a>

                        <div class="my-1 border-t" style="border-color: #e5e5e5;"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-3 px-4 py-2.5 hover:bg-red-50 transition-colors w-full text-left text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                <span class="text-sm font-medium">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
