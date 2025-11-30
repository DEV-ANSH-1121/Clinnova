<div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">{{ __('My Assigned Appointments') }}</h2>
        @if ($assignedAppointments->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">{{ __('common.date') }}</th>
                            <th class="text-left py-2">{{ __('common.time') }}</th>
                            <th class="text-left py-2">{{ __('Patient') }}</th>
                            <th class="text-left py-2">{{ __('Doctor') }}</th>
                            <th class="text-left py-2">{{ __('common.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assignedAppointments as $appointment)
                            <tr class="border-b">
                                <td class="py-2">{{ $appointment->scheduled_date?->format('Y-m-d') }}</td>
                                <td class="py-2">{{ $appointment->scheduled_time?->format('H:i') }}</td>
                                <td class="py-2">{{ $appointment->patient->name }}</td>
                                <td class="py-2">{{ $appointment->doctor->user->name }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">{{ __('No assigned appointments') }}</p>
        @endif
    </div>
</div>
