<x-app-layout>
    <x-slot name="header">
        {{ __('Edit Member') }}
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-edit text-navy-600"></i>
                    <h3 class="text-lg font-semibold text-gray-900">Edit: {{ $member->name }}</h3>
                </div>
            </div>
            <form method="POST" action="{{ route('members.update', $member) }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" :value="__('Full Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $member->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone Number')" />
                    <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone', $member->phone)" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('members.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i> Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-navy-900 hover:bg-navy-800 rounded-lg transition-colors shadow-sm">
                        <i class="fas fa-save mr-1"></i> Update Member
                    </button>
                </div>
            </form>
        </div>

        @if($member->donations_count > 0)
            <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-hand-holding-heart text-amber-500"></i>
                        <h3 class="text-lg font-semibold text-gray-900">Donation Summary</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-amber-50 rounded-lg p-4 text-center">
                            <p class="text-xs text-amber-700 font-medium">Total Donations</p>
                            <p class="text-2xl font-bold text-amber-600">{{ $member->donations_count }}</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <p class="text-xs text-green-700 font-medium">Total Amount</p>
                            <p class="text-2xl font-bold text-green-600">{{ number_format($member->donations_sum_amount ?? 0, 0) }} RWF</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
