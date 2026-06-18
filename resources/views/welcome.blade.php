<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Church Management System') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                [x-cloak] { display: none !important; }
                /* ... minimal inline styles will be replaced by Vite build ... */
            </style>
        @endif
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-navy-900 via-navy-800 to-navy-950 min-h-screen">
        <div class="min-h-screen flex flex-col">
            <!-- Top Navigation -->
            <nav class="px-6 py-4">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-church text-white text-lg"></i>
                        </div>
                        <span class="text-white text-xl font-bold">Church Management System</span>
                    </div>
                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-all shadow-lg hover:shadow-amber-500/25">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-5 py-2.5 text-white text-sm font-medium hover:text-amber-300 transition-colors">
                                    <i class="fas fa-sign-in-alt mr-2"></i> Log in
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-all shadow-lg hover:shadow-amber-500/25">
                                        <i class="fas fa-user-plus mr-2"></i> Get Started
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </nav>

            <!-- Main Hero Section -->
            <main class="flex-1 flex items-center">
                <div class="max-w-7xl mx-auto px-6 py-12 lg:py-20">
                    <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                        <!-- Left Content -->
                        <div class="text-center lg:text-left">
                            <div class="inline-flex items-center px-3 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-sm font-medium mb-6">
                                <i class="fas fa-cross mr-2"></i>
                                Rubavu District Church
                            </div>
                            <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold text-white leading-tight mb-6">
                                Manage Your Church
                                <span class="text-amber-500">Efficiently</span>
                            </h1>
                            <p class="text-lg text-navy-200 leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                                A modern, all-in-one solution for managing members, tracking donations, 
                                organizing events, and generating insightful reports for your church community.
                            </p>
                            @if (Route::has('register') && !Auth::check())
                                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                                    <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-all shadow-xl hover:shadow-amber-500/30 text-lg">
                                        <i class="fas fa-rocket mr-2"></i>
                                        Start Free Trial
                                    </a>
                                    <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-medium rounded-lg transition-all border border-white/20 backdrop-blur-sm">
                                        <i class="fas fa-play-circle mr-2"></i>
                                        Watch Demo
                                    </a>
                                </div>
                            @else
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-all shadow-xl hover:shadow-amber-500/30 text-lg">
                                    <i class="fas fa-tachometer-alt mr-2"></i>
                                    Go to Dashboard
                                </a>
                            @endif

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-8 mt-12 pt-8 border-t border-navy-700">
                                <div class="text-center lg:text-left">
                                    <p class="text-2xl font-bold text-amber-500">100%</p>
                                    <p class="text-sm text-navy-300">Secure &amp; Reliable</p>
                                </div>
                                <div class="text-center lg:text-left">
                                    <p class="text-2xl font-bold text-amber-500">Real-time</p>
                                    <p class="text-sm text-navy-300">Data Tracking</p>
                                </div>
                                <div class="text-center lg:text-left">
                                    <p class="text-2xl font-bold text-amber-500">Free</p>
                                    <p class="text-sm text-navy-300">Open Source</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Illustration -->
                        <div class="hidden lg:flex justify-center">
                            <div class="relative">
                                <!-- Main Card -->
                                <div class="w-96 bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10 p-8 shadow-2xl">
                                    <!-- Dashboard Preview -->
                                    <div class="space-y-6">
                                        <!-- Stats Cards Preview -->
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="bg-navy-800/50 rounded-xl p-4">
                                                <div class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center mb-2">
                                                    <i class="fas fa-users text-amber-500 text-sm"></i>
                                                </div>
                                                <p class="text-2xl font-bold text-white">150+</p>
                                                <p class="text-xs text-navy-300">Members</p>
                                            </div>
                                            <div class="bg-navy-800/50 rounded-xl p-4">
                                                <div class="w-8 h-8 bg-green-500/20 rounded-lg flex items-center justify-center mb-2">
                                                    <i class="fas fa-hand-holding-heart text-green-500 text-sm"></i>
                                                </div>
                                                <p class="text-2xl font-bold text-white">2.5M+</p>
                                                <p class="text-xs text-navy-300">Donations</p>
                                            </div>
                                        </div>

                                        <!-- Activity Preview -->
                                        <div class="bg-navy-800/30 rounded-xl p-4">
                                            <div class="flex items-center space-x-3 mb-3">
                                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                <span class="text-sm text-navy-200">Recent Activity</span>
                                            </div>
                                            <div class="space-y-3">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-8 h-8 bg-amber-500/20 rounded-full flex items-center justify-center">
                                                        <i class="fas fa-user text-amber-500 text-xs"></i>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-sm text-white">New member registered</p>
                                                        <p class="text-xs text-navy-400">2 minutes ago</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center">
                                                        <i class="fas fa-hand-holding-heart text-green-500 text-xs"></i>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-sm text-white">Donation recorded</p>
                                                        <p class="text-xs text-navy-400">15 minutes ago</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-8 h-8 bg-blue-500/20 rounded-full flex items-center justify-center">
                                                        <i class="fas fa-calendar-alt text-blue-500 text-xs"></i>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-sm text-white">Event created</p>
                                                        <p class="text-xs text-navy-400">1 hour ago</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Features Tags -->
                                        <div class="flex flex-wrap gap-2">
                                            <span class="px-3 py-1 bg-navy-800/50 rounded-full text-xs text-navy-200 border border-navy-700">
                                                <i class="fas fa-users mr-1 text-amber-500"></i>Members
                                            </span>
                                            <span class="px-3 py-1 bg-navy-800/50 rounded-full text-xs text-navy-200 border border-navy-700">
                                                <i class="fas fa-hand-holding-heart mr-1 text-amber-500"></i>Donations
                                            </span>
                                            <span class="px-3 py-1 bg-navy-800/50 rounded-full text-xs text-navy-200 border border-navy-700">
                                                <i class="fas fa-calendar-alt mr-1 text-amber-500"></i>Events
                                            </span>
                                            <span class="px-3 py-1 bg-navy-800/50 rounded-full text-xs text-navy-200 border border-navy-700">
                                                <i class="fas fa-chart-bar mr-1 text-amber-500"></i>Reports
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Decorative Elements -->
                                <div class="absolute -top-4 -right-4 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl"></div>
                                <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-navy-500/10 rounded-full blur-2xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="px-6 py-6 border-t border-navy-800">
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-church text-amber-500"></i>
                        <span class="text-navy-400 text-sm">Church Management System &copy; {{ date('Y') }}. Developed by OrNeLLa.</span>
                    </div>
                    <div class="flex items-center space-x-6">
                        <span class="text-navy-400 text-sm">Rubavu District</span>
                        <span class="text-navy-500">|</span>
                        <span class="text-navy-400 text-sm">Built with Laravel</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
