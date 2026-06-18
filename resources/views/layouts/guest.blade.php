<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Church Management System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-navy-900 via-navy-800 to-navy-950 min-h-screen">
        <div class="min-h-screen flex flex-col">
            <!-- Top Bar -->
            <div class="w-full px-6 py-4">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-church text-white text-lg"></i>
                        </div>
                        <span class="text-white text-lg font-bold">Church Management System</span>
                    </div>
                    @if (Route::has('login'))
                        <div class="flex items-center space-x-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors">
                                    <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-4 py-2 text-white text-sm font-medium hover:text-amber-300 transition-colors">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Log in
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors">
                                        <i class="fas fa-user-plus mr-1"></i> Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex items-center justify-center px-4 py-12">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <div class="w-full px-6 py-4 text-center">
                <p class="text-navy-300 text-sm">
                    &copy; {{ date('Y') }} Church Management System. Rubavu District. Developed by OrNeLLa.
                </p>
            </div>
        </div>
    </body>
</html>
