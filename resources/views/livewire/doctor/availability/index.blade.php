<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold">{{ __('common.availability') }}</h2>
        <p class="text-gray-600 dark:text-gray-400">{{ __('Set your working days and hours for') }} {{ $year }}
        </p>
    </div>

    <form wire:submit="save" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="space-y-6">
            @foreach (['monday' => __('Monday'), 'tuesday' => __('Tuesday'), 'wednesday' => __('Wednesday'), 'thursday' => __('Thursday'), 'friday' => __('Friday'), 'saturday' => __('Saturday'), 'sunday' => __('Sunday')] as $dayKey => $dayName)
                <div class="border rounded-lg p-4">
                    <div class="flex items-center gap-4 mb-4">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" wire:model="workingDays.{{ $dayKey }}.enabled" class="rounded">
                            <span class="font-medium">{{ $dayName }}</span>
                        </label>
                    </div>

                    @if ($workingDays[$dayKey]['enabled'] ?? false)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">{{ __('Start Time') }}</label>
                                <input type="time" wire:model="workingDays.{{ $dayKey }}.start"
                                    class="w-full px-3 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">{{ __('End Time') }}</label>
                                <input type="time" wire:model="workingDays.{{ $dayKey }}.end"
                                    class="w-full px-3 py-2 border rounded-lg">
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('common.save') }}
            </button>
        </div>
    </form>
</div>
