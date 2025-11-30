<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold">{{ __('common.appointments') }}</h2>
    </div>

    <div class="mb-6">
        <select wire:model.live="statusFilter" class="px-4 py-2 border rounded-lg">
            <option value="">{{ __('All Status') }}</option>
            <option value="requested">{{ __('Requested') }}</option>
            <option value="approved">{{ __('Approved') }}</option>
            <option value="consulted">{{ __('Consulted') }}</option>
        </select>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('Patient') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                {{ $appointment->scheduled_date?->format('Y-m-d') ?? $appointment->requested_date->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4">{{ $appointment->patient->name }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $appointment->status === 'approved'
                                        ? 'bg-green-100 text-green-800'
                                        : ($appointment->status === 'consulted'
                                            ? 'bg-blue-100 text-blue-800'
                                            : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('doctor.appointments.show', $appointment->id) }}" wire:navigate
                                    class="text-blue-600 hover:text-blue-800">
                                    {{ __('common.view') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                {{ __('No appointments found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $appointments->links() }}
        </div>
    </div>
</div>
