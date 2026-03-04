<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAKTURA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fakturaicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/fakturaicon.png') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">

    {{ $slot }}

</body>

</html>
