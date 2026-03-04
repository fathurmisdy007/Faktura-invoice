@php
    $routeName = request()->route()?->getName();
    $pageTitle = 'Dashboard';

    if (request()->routeIs('app.dashboard')) {
        $pageTitle = 'Dashboard';
    } elseif (request()->routeIs('admin.dashboard')) {
        $pageTitle = 'Admin Dashboard';
    } elseif (request()->routeIs('app.customers.*')) {
        $pageTitle = 'Customers';
    } elseif (request()->routeIs('app.invoices.*')) {
        $pageTitle = 'Invoices';
    } elseif (request()->routeIs('app.settings.bank.*')) {
        $pageTitle = 'Pengaturan Bank';
    } elseif (request()->routeIs('app.settings.template.*')) {
        $pageTitle = 'Template Pesan';
    } elseif (request()->routeIs('profile.*')) {
        $pageTitle = 'Profile';
    } elseif (!empty($routeName)) {
        $pageTitle = ucwords(str_replace('.', ' ', $routeName));
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} | FAKTURA</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>
    <link rel="icon" type="image/png" href="{{ asset('images/fakturaicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/fakturaicon.png') }}?v=2">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <script>
        (function () {
            const storedTheme = localStorage.getItem('theme');
            const isDark = storedTheme === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-950 overflow-hidden">

<div x-data="{
        open: false,
        isMobile: window.innerWidth < 640,
        darkMode: localStorage.getItem('theme') === 'dark',
        sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === '1',
        init() {
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth < 640;
            });
        },
        toggleTheme() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', this.darkMode);
        },
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed ? '1' : '0');
        }
    }"
    class="h-screen flex overflow-hidden">

    @include('layouts.navigation')

    <div class="flex-1 flex flex-col min-w-0 h-screen bg-white dark:bg-gray-900 overflow-hidden">
        <header class="h-16 bg-white dark:bg-gray-900 flex items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-3">
                <button @click="open = !open"
                    class="sm:hidden text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400"
                    aria-label="Buka menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $pageTitle }}</h1>
            </div>

            <div class="flex items-center gap-3">
                <button @click="toggleTheme()"
                    class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                    aria-label="Toggle dark mode">
                    <svg x-show="!darkMode" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.75a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0V5.5a.75.75 0 01.75-.75zm0 11.5a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0V17a.75.75 0 01.75-.75zm7.25-4.25a.75.75 0 01.75.75.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5zM6.25 12a.75.75 0 01.75.75.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5zm9.03-5.28a.75.75 0 011.06 0l1.06 1.06a.75.75 0 11-1.06 1.06l-1.06-1.06a.75.75 0 010-1.06zM7.66 14.34a.75.75 0 011.06 0 .75.75 0 010 1.06L7.66 16.46a.75.75 0 11-1.06-1.06l1.06-1.06zm8.68 2.12a.75.75 0 011.06 0 .75.75 0 010 1.06l-1.06 1.06a.75.75 0 11-1.06-1.06l1.06-1.06zM7.66 7.54a.75.75 0 010 1.06L6.6 9.66A.75.75 0 115.54 8.6L6.6 7.54a.75.75 0 011.06 0zM12 8.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7z"/>
                    </svg>
                    <svg x-show="darkMode" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21.75 14.5A9.75 9.75 0 1111.5 2.25a.75.75 0 01.73.97A7.5 7.5 0 0020.78 11.8a.75.75 0 01.97.73v1.97z"/>
                    </svg>
                </button>
                <div class="text-xs text-gray-500 dark:text-gray-400 hidden sm:block">{{ now()->format('d M Y') }}</div>
            </div>
        </header>

        <main class="flex-1 min-h-0 p-4 sm:p-6 overflow-y-auto">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-700 dark:text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <div x-show="open" x-cloak @click="open = false"
        class="fixed inset-0 z-40 bg-black/40 sm:hidden"></div>
</div>

</body>
</html>
