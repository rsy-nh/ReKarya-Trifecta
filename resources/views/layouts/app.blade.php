<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ReKarya — Pasar Kreasi & Bahan Olahan Daur Ulang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:wght@400;500;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rekarya-theme.css') }}">
</head>

<body>

    @include('partials.header.header')

    <div class="rk-page-content">
        @yield('content')
    </div>

    @include('partials.footer.footer')

</body>

</html>