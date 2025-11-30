<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Customer Details') }}</h2>
        <a href="{{ route('admin.customers.index') }}" wire:navigate
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
            {{ __('common.back') }}
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.name') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $user->localized_name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.email') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $user->email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.phone') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $user->phone ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Total Appointments') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $user->appointments->count() }}</p>
            </div>
        </div>
    </div>
</div>
