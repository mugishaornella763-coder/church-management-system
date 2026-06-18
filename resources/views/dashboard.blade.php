<x-app-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Members -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Members</p>
                        <p class="text-3xl font-bold text-navy-900 mt-1">{{ $totalMembers }}</p>
                    </div>
                    <div class="w-12 h-12 bg-navy-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-navy-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('members.index') }}" class="text-sm text-navy-600 hover:text-navy-800 font-medium">
                        View all members <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Total Donations -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Donations</p>
                        <p class="text-3xl font-bold text-amber-600 mt-1">{{ number_format($totalDonations, 0) }} RWF</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-hand-holding-heart text-amber-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-sm text-gray-500">{{ $donationCount }} donations recorded</span>
                </div>
            </div>

            <!-- Total Events -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Events</p>
                        <p class="text-3xl font-bold text-navy-900 mt-1">{{ $totalEvents }}</p>
                    </div>
                    <div class="w-12 h-12 bg-navy-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-navy-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('events.index') }}" class="text-sm text-navy-600 hover:text-navy-800 font-medium">
                        View all events <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Upcoming Events</p>
                        <p class="text-3xl font-bold text-amber-600 mt-1">{{ $upcomingEvents->count() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-amber-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    @if($upcomingEvents->isNotEmpty())
                        <span class="text-sm text-gray-500">Next: {{ $upcomingEvents->first()->name }}</span>
                    @else
                        <span class="text-sm text-gray-500">No upcoming events</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Donations -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-hand-holding-heart text-amber-500 mr-2"></i>Recent Donations
                        </h3>
                        <a href="{{ route('donations.index') }}" class="text-sm text-navy-600 hover:text-navy-800 font-medium">
                            View all <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentDonations->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($recentDonations as $donation)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-navy-100 rounded-full flex items-center justify-center">
                                            <span class="text-sm font-semibold text-navy-700">
                                                {{ substr($donation->member->name ?? 'N/A', 0, 2) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $donation->member->name ?? 'Unknown Member' }}</p>
                                            <p class="text-xs text-gray-500">{{ $donation->date->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-amber-600">{{ number_format($donation->amount, 0) }} RWF</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-hand-holding-heart text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">No donations recorded yet.</p>
                            <a href="{{ route('donations.create') }}" class="mt-3 inline-block text-sm text-navy-600 hover:text-navy-800 font-medium">
                                Record your first donation <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-calendar-alt text-navy-500 mr-2"></i>Upcoming Events
                        </h3>
                        <a href="{{ route('events.index') }}" class="text-sm text-navy-600 hover:text-navy-800 font-medium">
                            View all <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($upcomingEvents->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($upcomingEvents as $event)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-amber-100 rounded-lg flex flex-col items-center justify-center">
                                            <span class="text-xs font-bold text-amber-700">{{ $event->date->format('M') }}</span>
                                            <span class="text-lg font-bold text-amber-700 leading-none">{{ $event->date->format('d') }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $event->name }}</p>
                                            @if($event->location)
                                                <p class="text-xs text-gray-500">
                                                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $event->location }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-calendar-alt text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">No upcoming events.</p>
                            <a href="{{ route('events.create') }}" class="mt-3 inline-block text-sm text-navy-600 hover:text-navy-800 font-medium">
                                Create your first event <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Donors -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-crown text-amber-500 mr-2"></i>Top Donors
                        </h3>
                    </div>
                </div>
                <div class="p-6">
                    @if($topDonors->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($topDonors as $index => $donor)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 flex items-center justify-center">
                                            @if($index === 0)
                                                <i class="fas fa-medal text-amber-500 text-xl"></i>
                                            @elseif($index === 1)
                                                <i class="fas fa-medal text-gray-400 text-xl"></i>
                                            @elseif($index === 2)
                                                <i class="fas fa-medal text-amber-700 text-xl"></i>
                                            @else
                                                <span class="text-sm font-bold text-gray-400">#{{ $index + 1 }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $donor->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $donor->donations_count ?? 0 }} donations</p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-amber-600">{{ number_format($donor->donations_sum_amount ?? 0, 0) }} RWF</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-crown text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">No donation data yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Members -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-user-plus text-navy-500 mr-2"></i>Recent Members
                        </h3>
                        <a href="{{ route('members.index') }}" class="text-sm text-navy-600 hover:text-navy-800 font-medium">
                            View all <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentMembers->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($recentMembers as $member)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-navy-100 rounded-full flex items-center justify-center">
                                            <span class="text-sm font-semibold text-navy-700">
                                                {{ substr($member->name, 0, 2) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $member->name }}</p>
                                            <p class="text-xs text-gray-500">
                                                @if($member->phone)
                                                    <i class="fas fa-phone mr-1"></i>{{ $member->phone }}
                                                @endif
                                                {{ $member->donations_count }} donations
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-users text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">No members yet.</p>
                            <a href="{{ route('members.create') }}" class="mt-3 inline-block text-sm text-navy-600 hover:text-navy-800 font-medium">
                                Add your first member <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
