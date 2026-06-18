<x-app-layout>
    <x-slot name="header">
        {{ __('Events') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-navy-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-navy-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Events</p>
                    <p class="text-xl font-bold text-navy-900">{{ $events->total() }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-green-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Upcoming</p>
                    <p class="text-xl font-bold text-green-700">{{ $upcomingCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-gray-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Past Events</p>
                    <p class="text-xl font-bold text-gray-700">{{ $pastCount }}</p>
                </div>
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">All Events</h3>
            <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-navy-900 text-white text-sm font-medium rounded-lg hover:bg-navy-800 transition-colors shadow-sm">
                <i class="fas fa-plus mr-2"></i>
                Create Event
            </a>
        </div>

        <!-- Events Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($events as $event)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex flex-col items-center justify-center mr-3">
                                            <span class="text-xs font-bold text-amber-700">{{ $event->date->format('M') }}</span>
                                            <span class="text-lg font-bold text-amber-700 leading-none">{{ $event->date->format('d') }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $event->name }}</p>
                                            @if($event->description)
                                                <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($event->description, 40) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <i class="fas fa-calendar-day mr-1 text-gray-400"></i>{{ $event->date->format('l, F d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($event->location)
                                        <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>{{ $event->location }}
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($event->date >= today())
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                            <i class="fas fa-clock mr-1"></i>Upcoming
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-500">
                                            <i class="fas fa-check mr-1"></i>Past
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('events.edit', $event) }}" class="text-navy-600 hover:text-navy-800 bg-navy-50 hover:bg-navy-100 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </a>
                                        <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                                <i class="fas fa-trash mr-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <i class="fas fa-calendar-alt text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500 text-sm">No events created yet.</p>
                                    <a href="{{ route('events.create') }}" class="mt-2 inline-block text-sm text-navy-600 hover:text-navy-800 font-medium">
                                        Create your first event <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($events->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
