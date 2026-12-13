<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'INDOFROZ') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cropped.png') }}">

    <!-- Font (Outfit) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-login-clean {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(224, 231, 255, 0.5) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(219, 234, 254, 0.5) 0px, transparent 50%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='86.6' viewBox='0 0 100 86.6'%3E%3Cpath d='M50 0 L100 28.87 L100 86.6 L50 57.74 L0 86.6 L0 28.87 Z' fill='none' stroke='%23e2e8f0' stroke-width='1.2' stroke-opacity='0.6'/%3E%3C/svg%3E");
            background-size: auto, auto, 100px 86.6px;
        }
    </style>
</head>

<body class="font-sans text-slate-800 antialiased bg-login-clean min-h-screen flex flex-col justify-between items-center px-4 py-8 selection:bg-blue-600 selection:text-white">
    <div class="w-full flex-1 flex flex-col items-center justify-center max-w-md my-auto">
        {{ $slot }}
    </div>

    <footer class="mt-8 text-center text-xs text-slate-400 font-medium">
        <span class="font-bold text-slate-600">INDOFROZ</span> &copy; {{ date('Y') }} All Rights Reserved.
    </footer>

    <x-toast />
</body>

</html>
