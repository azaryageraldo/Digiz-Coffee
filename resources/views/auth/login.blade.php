<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Digiz Coffee & Eatery</title>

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

        body {
            background: linear-gradient(135deg, #FAF8F5 0%, #f5f0e8 100%);
        }

        .coffee-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%233B2F2F' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>

<body class="font-sans antialiased coffee-pattern">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo & Brand -->
            <div class="text-center mb-8">
                <div class="inline-block">
                    <img src="{{ asset('logo.jpg') }}" alt="Digiz Coffee Logo"
                        class="w-24 h-24 mx-auto rounded-2xl shadow-2xl mb-4 ring-4 ring-white">
                </div>
                <h1 class="text-3xl font-bold mb-2" style="color: var(--color-primary);">
                    DIGIZ COFFEE
                </h1>
                <p class="text-xl font-semibold mb-1" style="color: var(--color-accent);">
                    & EATERY
                </p>
                <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                    Admin Panel Login
                </p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 border" style="border-color: #e5e5e5;">
                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 p-4 rounded-xl border-l-4"
                        style="background-color: #e8f5e9; border-color: var(--color-success);">
                        <p class="text-sm font-medium" style="color: #2e7d32;">{{ session('status') }}</p>
                    </div>
                @endif

                <!-- Welcome Text -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold mb-1" style="color: var(--color-primary);">
                        Selamat Datang! 👋
                    </h2>
                    <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                        Silakan login untuk melanjutkan ke panel admin
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5" style="color: var(--color-text); opacity: 0.4;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                    </path>
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="admin@example.com"
                                class="w-full pl-12 pr-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none focus:ring-4"
                                style="border-color: #e5e5e5; color: var(--color-text);"
                                onfocus="this.style.borderColor='var(--color-accent)'; this.style.boxShadow='0 0 0 4px rgba(244, 160, 36, 0.1)'"
                                onblur="this.style.borderColor='#e5e5e5'; this.style.boxShadow='none'">
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-semibold mb-2"
                            style="color: var(--color-text);">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5" style="color: var(--color-text); opacity: 0.4;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="w-full pl-12 pr-12 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none focus:ring-4"
                                style="border-color: #e5e5e5; color: var(--color-text);"
                                onfocus="this.style.borderColor='var(--color-accent)'; this.style.boxShadow='0 0 0 4px rgba(244, 160, 36, 0.1)'"
                                onblur="this.style.borderColor='#e5e5e5'; this.style.boxShadow='none'">

                            <!-- Toggle Password Visibility -->
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center transition-colors"
                                style="color: var(--color-text); opacity: 0.4;" onmouseover="this.style.opacity='0.7'"
                                onmouseout="this.style.opacity='0.4'">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                    </path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center mb-6">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-2 transition-colors cursor-pointer"
                            style="border-color: #e5e5e5; color: var(--color-accent);">
                        <label for="remember_me" class="ml-2 text-sm cursor-pointer"
                            style="color: var(--color-text);">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit"
                        class="w-full py-3.5 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]"
                        style="background: linear-gradient(135deg, var(--color-accent) 0%, #d68a1a 100%);">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Masuk ke Panel Admin
                        </span>
                    </button>
                </form>

                <!-- Footer Info -->
                <div class="mt-6 pt-6 border-t text-center" style="border-color: #e5e5e5;">
                    <p class="text-xs" style="color: var(--color-text); opacity: 0.5;">
                        &copy; {{ date('Y') }} DIGIZ COFFEE & EATERY. All rights reserved.
                    </p>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-6 text-center">
                <p class="text-sm" style="color: var(--color-text); opacity: 0.6;">
                    Butuh bantuan?
                    <a href="#" class="font-semibold transition-colors" style="color: var(--color-accent);"
                        onmouseover="this.style.textDecoration='underline'"
                        onmouseout="this.style.textDecoration='none'">
                        Hubungi Support
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
