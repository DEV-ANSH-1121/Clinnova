<div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                        {{ __('common.date') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                        {{ __('Patient') }}</th>
                    @if ($role === 'admin')
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('Doctor') }}</th>
                    @endif
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                        {{ __('common.status') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                        {{ __('common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $appointment->scheduled_date?->format('Y-m-d') ?? $appointment->requested_date->format('Y-m-d') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $appointment->patient->name }}
                        </td>
                        @if ($role === 'admin')
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $appointment->doctor->user->name }}
                            </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $appointment->status === 'approved'
                                    ? 'bg-green-100 text-green-800'
                                    : ($appointment->status === 'rejected'
                                        ? 'bg-red-100 text-red-800'
                                        : ($appointment->status === 'consulted'
                                            ? 'bg-blue-100 text-blue-800'
                                            : 'bg-yellow-100 text-yellow-800')) }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button wire:click="$dispatch('view-appointment', {id: {{ $appointment->id }}})"
                                class="text-blue-600 hover:text-blue-800">
                                {{ __('common.view') }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $role === 'admin' ? '5' : '4' }}" class="px-6 py-4 text-center text-gray-500">
                            {{ __('No appointments found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $appointments->links() }}
    </div>
</div>
