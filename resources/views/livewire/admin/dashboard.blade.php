<div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('common.customers') }}</p>
                    <p class="text-2xl font-bold mt-2">{{ $totalCustomers }}</p>
                </div>
                <i class="ki-filled ki-profile-user text-4xl text-blue-500"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('common.doctors') }}</p>
                    <p class="text-2xl font-bold mt-2">{{ $totalDoctors }}</p>
                </div>
                <i class="ki-filled ki-user text-4xl text-green-500"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('common.staff') }}</p>
                    <p class="text-2xl font-bold mt-2">{{ $totalStaff }}</p>
                </div>
                <i class="ki-filled ki-people text-4xl text-purple-500"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('common.appointments') }}
                        ({{ __('common.pending') }})</p>
                    <p class="text-2xl font-bold mt-2">{{ $pendingAppointments }}</p>
                </div>
                <i class="ki-filled ki-calendar text-4xl text-orange-500"></i>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">{{ __('Upcoming Appointments') }}</h2>
        @if ($upcomingAppointments->count() > 0)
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
                        @foreach ($upcomingAppointments as $appointment)
                            <tr class="border-b">
                                <td class="py-2">{{ $appointment->scheduled_date?->format('Y-m-d') }}</td>
                                <td class="py-2">{{ $appointment->scheduled_time?->format('H:i') }}</td>
                                <td class="py-2">{{ $appointment->patient->name }}</td>
                                <td class="py-2">{{ $appointment->doctor->user->name }}</td>
                                <td class="py-2">
                                    <span
                                        class="px-2 py-1 rounded text-xs {{ $appointment->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">{{ __('No upcoming appointments') }}</p>
        @endif
    </div>
</div>
