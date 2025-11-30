<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Appointment Details') }}</h2>
        <a href="{{ route('admin.appointments.index') }}" wire:navigate
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
            {{ __('common.back') }}
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Patient') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $appointment->patient->localized_name ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Doctor') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $appointment->doctor->user->localized_name ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Service') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $appointment->service->name ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Status') }}</label>
                <p class="text-gray-900 dark:text-white">{{ ucfirst($appointment->status) }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Requested Date') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $appointment->requested_date?->format('Y-m-d') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Scheduled Date') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $appointment->scheduled_date?->format('Y-m-d') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Scheduled Time') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $appointment->scheduled_time ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
