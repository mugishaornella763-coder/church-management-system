<div class="bg-white border-b border-gray-200 px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
    <div class="flex items-center">
        <h2 class="text-lg font-semibold text-gray-800">
            @isset($header)
                {{ $header }}
            @else
                Dashboard
            @endisset
        </h2>
    </div>
    <div class="flex items-center space-x-3">
        <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-user-cog mr-1"></i> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}" class="inline lg:hidden">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </button>
        </form>
    </div>
</div>
