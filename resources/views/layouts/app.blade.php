<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', '1811 Store') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            
            {{-- Pastikan <x-navbar /> ada di sini, di luar <main> --}}
            <x-navbar />

            <main>
                @yield('content')
            </main>

            {{-- Tambahkan footer jika belum ada --}}
            <x-footer />
        </div>
        <script>
            // Script untuk mobile menu toggler
            const toggler = document.getElementById('navbar-toggler');
            const navLinksWrapper = document.getElementById('nav-links-wrapper');
            const navIcons = document.getElementById('nav-icons');
            if (toggler) {
                toggler.addEventListener('click', () => {
                    navLinksWrapper.classList.toggle('show');
                    if (navIcons) {
                        navIcons.classList.toggle('show');
                    }
                });
            }
        </script>
    </body>
</html>
