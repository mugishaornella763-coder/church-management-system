<x-app-layout>
    <x-slot name="header">
        {{ __('Donations') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hand-holding-heart text-amber-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Donations</p>
                    <p class="text-xl font-bold text-amber-700">{{ number_format($totalAmount, 0) }} RWF</p>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-navy-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-receipt text-navy-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Number of Donations</p>
                    <p class="text-xl font-bold text-navy-900">{{ $totalDonations }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-green-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Average Donation</p>
                    <p class="text-xl font-bold text-green-700">{{ $totalDonations > 0 ? number_format($totalAmount / $totalDonations, 0) : 0 }} RWF</p>
                </div>
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">All Donations</h3>
            <a href="{{ route('donations.create') }}" class="inline-flex items-center px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors shadow-sm">
                <i class="fas fa-plus mr-2"></i>
                Record Donation
            </a>
        </div>

        <!-- Donations Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recorded</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($donations as $donation)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-navy-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-sm font-semibold text-navy-700">{{ substr($donation->member->name ?? '?', 0, 2) }}</span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $donation->member->name ?? 'Deleted Member' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-amber-600">{{ number_format($donation->amount, 0) }} RWF</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <i class="fas fa-calendar-day mr-1 text-gray-400"></i>{{ $donation->date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $donation->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('donations.edit', $donation) }}" class="text-navy-600 hover:text-navy-800 bg-navy-50 hover:bg-navy-100 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </a>
                                        <form method="POST" action="{{ route('donations.destroy', $donation) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this donation?');">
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
                                    <i class="fas fa-hand-holding-heart text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500 text-sm">No donations recorded yet.</p>
                                    <a href="{{ route('donations.create') }}" class="mt-2 inline-block text-sm text-navy-600 hover:text-navy-800 font-medium">
                                        Record your first donation <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($donations->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $donations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
