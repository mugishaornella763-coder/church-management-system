<nav class="fixed inset-y-0 left-0 w-64 bg-navy-900 text-white hidden lg:flex flex-col z-30 shadow-xl">
    <!-- Logo Area -->
    <div class="px-6 py-5 border-b border-navy-700">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-church text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-white">Church System</h1>
                <p class="text-xs text-navy-300">Rubavu District</p>
            </div>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <p class="px-3 text-xs font-semibold text-navy-400 uppercase tracking-wider">Main Menu</p>

        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150">
            <i class="fas fa-home w-5 h-5 mr-3 text-center"></i>
            <span>Dashboard</span>
        </x-nav-link>

        <x-nav-link :href="route('members.index')" :active="request()->routeIs('members.*')" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150">
            <i class="fas fa-users w-5 h-5 mr-3 text-center"></i>
            <span>Members</span>
        </x-nav-link>

        <x-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.*')" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150">
            <i class="fas fa-hand-holding-heart w-5 h-5 mr-3 text-center"></i>
            <span>Donations</span>
        </x-nav-link>

        <x-nav-link :href="route('events.index')" :active="request()->routeIs('events.*')" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150">
            <i class="fas fa-calendar-alt w-5 h-5 mr-3 text-center"></i>
            <span>Events</span>
        </x-nav-link>
    </div>

    <!-- Bottom Section -->
    <div class="px-3 py-4 border-t border-navy-700">
        <div class="flex items-center px-3 py-2">
            <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center text-sm font-bold text-navy-900">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="ml-3 flex-1 min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-navy-300 hover:text-white transition-colors" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Overlay -->
<div x-data="{ open: false }" class="lg:hidden">
    <!-- Toggle Button -->
    <button @click="open = !open" class="fixed top-4 left-4 z-50 p-2 rounded-lg bg-navy-900 text-white shadow-lg">
        <i class="fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
    </button>

    <!-- Overlay -->
    <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 bg-black/50 z-40"></div>

    <!-- Mobile Sidebar -->
    <div x-show="open" x-cloak class="fixed inset-y-0 left-0 w-64 bg-navy-900 text-white z-50 shadow-xl transform transition-transform">
        <div class="px-6 py-5 border-b border-navy-700">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-church text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Church System</h1>
                    <p class="text-xs text-navy-300">Rubavu District</p>
                </div>
            </a>
        </div>
        <div class="px-3 py-4 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <i class="fas fa-home w-5 mr-2"></i> Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('members.index')" :active="request()->routeIs('members.*')">
                <i class="fas fa-users w-5 mr-2"></i> Members
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.*')">
                <i class="fas fa-hand-holding-heart w-5 mr-2"></i> Donations
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.*')">
                <i class="fas fa-calendar-alt w-5 mr-2"></i> Events
            </x-responsive-nav-link>
        </div>
        <div class="absolute bottom-0 left-0 right-0 px-3 py-4 border-t border-navy-700">
            <div class="flex items-center px-3 py-2">
                <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center text-sm font-bold text-navy-900">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="ml-3 flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-navy-300 hover:text-white transition-colors" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
