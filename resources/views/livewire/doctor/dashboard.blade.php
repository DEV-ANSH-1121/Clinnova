<div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">{{ __('Today\'s Appointments') }}</h2>
            @if ($todayAppointments->count() > 0)
                <div class="space-y-3">
                    @foreach ($todayAppointments as $appointment)
                        <div class="border-b pb-3">
                            <p class="font-medium">{{ $appointment->patient->name }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->scheduled_time?->format('H:i') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">{{ __('No appointments today') }}</p>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">{{ __('Upcoming Appointments') }}</h2>
            @if ($upcomingAppointments->count() > 0)
                <div class="space-y-3">
                    @foreach ($upcomingAppointments as $appointment)
                        <div class="border-b pb-3">
                            <p class="font-medium">{{ $appointment->patient->name }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->scheduled_date?->format('Y-m-d') }}
                                {{ $appointment->scheduled_time?->format('H:i') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">{{ __('No upcoming appointments') }}</p>
            @endif
        </div>
    </div>
</div>
