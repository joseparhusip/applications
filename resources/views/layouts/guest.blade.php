<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- INI ADALAH CSRF TOKEN YANG DIPERLUKAN. SUDAH ADA DAN SUDAH BENAR. --}}
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', '1811 Studio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body class="auth-body">
        <div class="auth-container">
            <div class="auth-logo">
                <a href="/">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="1811 Studio Logo">
                    <span><b>1811</b>.studio</span>
                </a>
            </div>

            {{-- Ini akan menampilkan konten form login, register, atau forgot password --}}
            {{ $slot }}
        </div>
    </body>
</html>