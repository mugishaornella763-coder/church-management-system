<x-app-layout>
    <x-slot name="header">
        {{ __('Edit Donation') }}
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-hand-holding-heart text-amber-500"></i>
                    <h3 class="text-lg font-semibold text-gray-900">Edit Donation</h3>
                </div>
            </div>
            <form method="POST" action="{{ route('donations.update', $donation) }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="member_id" :value="__('Member')" />
                    <select id="member_id" name="member_id" required class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                        <option value="">Select a member...</option>
                        @foreach($members as $member)
                            <option value="{{ $member->member_id }}" {{ old('member_id', $donation->member_id) == $member->member_id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="amount" :value="__('Amount (RWF)')" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">RWF</span>
                        </div>
                        <x-text-input id="amount" class="block mt-1 w-full pl-12" type="number" step="0.01" min="0" name="amount" :value="old('amount', $donation->amount)" required />
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="date" :value="__('Donation Date')" />
                    <x-text-input id="date" class="block mt-1 w-full" type="date" name="date" :value="old('date', $donation->date->format('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('donations.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i> Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-lg transition-colors shadow-sm">
                        <i class="fas fa-save mr-1"></i> Update Donation
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
