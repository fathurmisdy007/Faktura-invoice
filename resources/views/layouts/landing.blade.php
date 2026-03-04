<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>FAKTURA</title>
        <link rel="icon" type="image/png" href="{{ asset('images/fakturaicon.png') }}?v=2">
        <link rel="apple-touch-icon" href="{{ asset('images/fakturaicon.png') }}?v=2">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 text-slate-100 antialiased">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,_#0f172a_0%,_#020617_55%)]"></div>
            @yield('content')
        </div>
    </body>
</html>
