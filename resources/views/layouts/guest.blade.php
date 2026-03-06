<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased text-gray-900 h-full" style="font-family: 'Montserrat', sans-serif;">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative" style="background: linear-gradient(135deg, #1e3a8a 0%, #312e81 50%, #4338ca 100%);">
            <!-- Decorative Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <svg class="absolute -top-24 -left-24 w-96 h-96 opacity-20 text-blue-400" fill="currentColor" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="0.5" />
                    <circle cx="50" cy="50" r="35" fill="none" stroke="currentColor" stroke-width="0.5" />
                    <circle cx="50" cy="50" r="30" fill="none" stroke="currentColor" stroke-width="0.5" />
                </svg>
                <svg class="absolute -bottom-24 -right-24 w-96 h-96 opacity-20 text-indigo-400" fill="currentColor" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="0.5" />
                    <circle cx="50" cy="50" r="35" fill="none" stroke="currentColor" stroke-width="0.5" />
                    <circle cx="50" cy="50" r="30" fill="none" stroke="currentColor" stroke-width="0.5" />
                </svg>
                <div class="absolute top-1/4 right-1/4 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse"></div>
                <div class="absolute bottom-1/4 left-1/4 w-64 h-64 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse" style="animation-delay: 2s;"></div>
            </div>

            <div class="relative z-10">
                <a href="/">
                    <img src="https://admin.tripcart.io/imagens/tripcartLogo.png" alt="TripCart" class="h-16 drop-shadow-lg object-contain" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg relative z-10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
