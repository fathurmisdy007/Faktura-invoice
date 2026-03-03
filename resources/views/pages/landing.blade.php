<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktura - Invoice Automation</title>

    @vite('resources/css/app.css')

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/fakturaicon.png') }}?v=1">
    <link rel="icon" type="image/png" href="{{ asset('images/fakturaicon.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Alpine Cloak -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body 
    x-data="{ loading: true }"
    x-init="window.addEventListener('load', () => loading = false)"
    class="bg-gradient-to-br from-emerald-100 via-teal-200 to-blue-200"
>

    <!-- ================= SKELETON LOADING ================= -->
    <div 
        x-show="loading"
        x-transition.opacity.duration.500ms
        x-cloak
        class="fixed inset-0 z-50 bg-white"
    >
        <div class="animate-pulse">

            <!-- Navbar Skeleton -->
            <div class="h-16 bg-gray-200"></div>

            <!-- Hero Skeleton -->
            <div class="max-w-6xl mx-auto px-6 py-20 space-y-6">
                <div class="h-10 bg-gray-300 rounded w-2/3"></div>
                <div class="h-6 bg-gray-200 rounded w-1/2"></div>
                <div class="h-12 bg-gray-300 rounded w-40"></div>
            </div>

            <!-- Features Skeleton -->
            <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto px-6 py-20">
                <div class="h-40 bg-gray-200 rounded-xl"></div>
                <div class="h-40 bg-gray-200 rounded-xl"></div>
                <div class="h-40 bg-gray-200 rounded-xl"></div>
            </div>

            <!-- Pricing Skeleton -->
            <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto px-6 py-20">
                <div class="h-64 bg-gray-200 rounded-xl"></div>
                <div class="h-64 bg-gray-300 rounded-xl"></div>
                <div class="h-64 bg-gray-200 rounded-xl"></div>
            </div>

        </div>
    </div>
    <!-- ===================================================== -->


    <!-- NAVBAR -->
    <div x-show="!loading" x-transition.opacity>
        <x-landing.navbar />
    </div>

    <main x-show="!loading" x-transition.opacity class="flex flex-col">

        <!-- HERO -->
        <x-landing.hero />

        <!-- FEATURES -->
        <x-landing.features />

        <!-- CTA -->
        <x-landing.cta />

        <!-- PRICING -->
        <x-landing.pricing />

        <!-- FAQ -->
        <x-landing.faq />

    </main>

    <!-- FOOTER -->
    <div x-show="!loading" x-transition.opacity>
        <x-landing.footer />
    </div>


    <!-- AlpineJS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>