<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kedai Sambel Borju') }} - Admin Access</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

        <!-- Favicon / Page Tab Icon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo-b.png') }}?v=2">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50 h-full">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
            <div class="w-full sm:max-w-md flex flex-col items-center">
                <!-- Brand Header -->
                <a href="/" class="flex items-center gap-3 mb-6 hover:opacity-90 transition-opacity">
                    <x-application-logo class="w-12 h-12 shrink-0" />
                    <span class="font-display font-black text-2xl tracking-tight text-borju-800">Sambel Borju</span>
                </a>

                <!-- Card container -->
                <div class="w-full bg-white rounded-2xl border border-gray-200/80 shadow-xl p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>

