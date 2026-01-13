<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin Panel' }} - Digiz Coffee House</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --color-primary: #3B2F2F;
            --color-accent: #F4A024;
            --color-background: #FAF8F5;
            --color-text: #1E1E1E;
            --color-success: #4CAF50;
        }

        /* Hide elements with x-cloak until Alpine.js loads */
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="font-sans antialiased" style="background-color: var(--color-background);" x-data="{ sidebarOpen: true }">
    <div class="flex min-h-screen">
        <!-- Sidebar - Fixed Position -->
        <aside x-show="sidebarOpen || window.innerWidth >= 1024" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed top-0 left-0 h-screen w-64 flex flex-col shadow-xl z-40 lg:translate-x-0"
            style="background: linear-gradient(180deg, #3B2F2F 0%, #2d2424 100%);">

            <!-- Logo & Brand -->
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.jpg') }}" alt="Digiz Coffee Logo"
                        class="w-12 h-12 rounded-lg object-cover shadow-lg">
                    <div>
                        <h1 class="text-white font-bold text-base leading-tight">DIGIZ COFFEE</h1>
                        <p class="text-xs font-medium" style="color: var(--color-accent);">& EATERY</p>
                        <p class="text-white/50 text-xs mt-0.5">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                    style="{{ request()->routeIs('admin.dashboard') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                    <div class="w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </div>
                    <span
                        class="font-semibold text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Dashboard</span>
                </a>

                @if (auth()->user()->hasPermission('manage_menus'))
                    <!-- Menu -->
                    <a href="{{ route('admin.menus.index') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.menus.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.menus.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.menus.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.menus.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Menu</span>
                    </a>
                @endif

                @if (auth()->user()->hasPermission('manage_categories'))
                    <!-- Kategori -->
                    <a href="{{ route('admin.categories.index') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.categories.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Kategori</span>
                    </a>
                @endif

                @if (auth()->user()->hasPermission('manage_orders'))
                    <!-- Pesanan -->
                    <a href="{{ route('admin.orders.index') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.orders.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Pesanan</span>
                    </a>
                @endif

                @if (auth()->user()->hasPermission('manage_payments'))
                    <!-- Pembayaran -->
                    <a href="{{ route('admin.payments.index') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.payments.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.payments.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.payments.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.payments.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Pembayaran</span>
                    </a>
                @endif

                @if (auth()->user()->hasPermission('manage_tables'))
                    <!-- Meja -->
                    <a href="{{ route('admin.tables.index') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.tables.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.tables.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.tables.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.tables.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Meja</span>
                    </a>
                @endif

                @if (auth()->user()->hasPermission('access_reports'))
                    <!-- Laporan -->
                    <a href="{{ route('admin.reports.transaction') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.reports.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.reports.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 00-2-2m0 0h2a2 2 0 012 2v6a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Laporan</span>
                    </a>
                @endif

                <!-- Divider -->
                <div class="my-3 border-t border-white/10"></div>

                @if (auth()->user()->role === 'admin')
                    <!-- Kelola User -->
                    <a href="{{ route('admin.users.index') }}"
                        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'shadow-lg' : 'hover:bg-white/5' }}"
                        style="{{ request()->routeIs('admin.users.*') ? 'background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);' : '' }}">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="font-semibold text-sm {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }}">Kelola
                            User</span>
                    </a>
                @endif
            </nav>

            <!-- User Info -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 px-3 py-2 rounded-xl"
                    style="background-color: rgba(255,255,255,0.05);">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold shadow-lg"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-white/60 truncate">{{ auth()->user()->email ?? 'admin@example.com' }}
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay for mobile -->
        <div x-show="sidebarOpen && window.innerWidth < 1024" @click="sidebarOpen = false"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-30 lg:hidden">
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen transition-all duration-300"
            :class="sidebarOpen ? 'lg:ml-64' : 'ml-0'">
            <!-- Header -->
            <x-admin.header>
                <x-slot name="toggleButton">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="p-2.5 rounded-xl hover:bg-gray-100 transition-all duration-200 lg:hidden">
                        <svg class="w-6 h-6" style="color: var(--color-text);" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </x-slot>

                @if (isset($backUrl))
                    <x-slot name="backUrl">{{ $backUrl }}</x-slot>
                @endif

                @if (isset($breadcrumb))
                    <x-slot name="breadcrumb">{{ $breadcrumb }}</x-slot>
                @endif

                {{ $title ?? 'Dashboard' }}
            </x-admin.header>

            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <x-admin.footer />
        </div>
    </div>
</body>

</html>
