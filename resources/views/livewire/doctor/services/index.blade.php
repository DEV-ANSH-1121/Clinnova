<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold">{{ __('Services & Fees') }}</h2>
        <p class="text-gray-600 dark:text-gray-400">{{ __('Set your consultation fees for each service') }}</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('Default Price') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('Your Fee') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($services as $service)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">{{ $service->name }}</td>
                            <td class="px-6 py-4">
                                {{ $service->price ? '$' . number_format($service->price, 2) : 'N/A' }}</td>
                            <td class="px-6 py-4">
                                @if ($doctor)
                                    {{ $doctor->services->where('id', $service->id)->first()?->pivot->fee ? '$' . number_format($doctor->services->where('id', $service->id)->first()->pivot->fee, 2) : 'Not Set' }}
                                @else
                                    Not Set
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <button class="text-blue-600 hover:text-blue-800">
                                    {{ __('Set Fee') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                {{ __('No services available') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
