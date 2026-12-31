<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ReKarya - Marketplace Kreasi Daur Ulang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rekarya.css') }}">
</head>

<body>
    @include('partials.header.header')

    <main>
        <div class="rk-container">
            @if (session('success'))<div class="rk-alert success">{{ session('success') }}</div>@endif
            @if (session('status'))<div class="rk-alert success">{{ session('status') }}</div>@endif
            @if (session('error'))<div class="rk-alert error">{{ session('error') }}</div>@endif
            @if ($errors->any())
            <div class="rk-alert error">
                @foreach ($errors->all() as $err)<div>• {{ $err }}</div>@endforeach
            </div>
            @endif

            @yield('content')
        </div>
    </main>

    @include('partials.footer.footer')

    <script>
        document.addEventListener('click', (e) => {
            const dd = document.getElementById('profileDd');
            if (dd && !dd.contains(e.target)) dd.classList.remove('open');
        });

        function togglePassword(btn) {
            const input = btn.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.textContent = input.type === 'password' ? '👁' : '🙈';
        }
    </script>
    @stack('scripts')
</body>

</html>