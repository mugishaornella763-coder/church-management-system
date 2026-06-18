<x-app-layout>
    <x-slot name="header">
        {{ __('Members') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-navy-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-navy-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Members</p>
                    <p class="text-xl font-bold text-navy-900">{{ $members->total() }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hand-holding-heart text-green-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Donors</p>
                    <p class="text-xl font-bold text-green-700">{{ $donorCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus text-amber-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Registered</p>
                    <p class="text-xl font-bold text-amber-700">{{ $members->total() }}</p>
                </div>
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">All Members</h3>
            <a href="{{ route('members.create') }}" class="inline-flex items-center px-4 py-2 bg-navy-900 text-white text-sm font-medium rounded-lg hover:bg-navy-800 transition-colors shadow-sm">
                <i class="fas fa-plus mr-2"></i>
                Add Member
            </a>
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Donations</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Given</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($members as $member)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-navy-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-sm font-semibold text-navy-700">{{ substr($member->name, 0, 2) }}</span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $member->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($member->phone)
                                        <i class="fas fa-phone mr-1 text-gray-400"></i>{{ $member->phone }}
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $member->donations_count > 0 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $member->donations_count ?? 0 }} donations
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-amber-600">
                                    @if($member->donations_sum_amount)
                                        {{ number_format($member->donations_sum_amount, 0) }} RWF
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $member->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('members.edit', $member) }}" class="text-navy-600 hover:text-navy-800 bg-navy-50 hover:bg-navy-100 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </a>
                                        <form method="POST" action="{{ route('members.destroy', $member) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this member?');">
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
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <i class="fas fa-users text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500 text-sm">No members registered yet.</p>
                                    <a href="{{ route('members.create') }}" class="mt-2 inline-block text-sm text-navy-600 hover:text-navy-800 font-medium">
                                        Add your first member <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($members->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
