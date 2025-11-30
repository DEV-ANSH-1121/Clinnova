<div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="text-xl font-semibold mb-4">{{ __('Appointment Details') }}</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">{{ __('Patient') }}</p>
                <p class="font-medium">{{ $appointment->patient->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('Doctor') }}</p>
                <p class="font-medium">{{ $appointment->doctor->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('common.date') }}</p>
                <p class="font-medium">
                    {{ $appointment->scheduled_date?->format('Y-m-d') ?? $appointment->requested_date->format('Y-m-d') }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('common.time') }}</p>
                <p class="font-medium">{{ $appointment->scheduled_time?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('common.status') }}</p>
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
            </div>
            @if ($appointment->reason)
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">{{ __('Reason') }}</p>
                    <p class="font-medium">{{ $appointment->reason }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Consultation Logs -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-4">{{ __('Consultation Logs') }}</h3>
        <div class="space-y-3">
            @forelse($logs as $log)
                <div class="border-l-4 border-blue-500 pl-4 py-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</p>
                            <p class="text-sm text-gray-500">{{ $log->user->name }} -
                                {{ $log->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>
                    @if ($log->notes)
                        <p class="text-sm mt-1">{{ $log->notes }}</p>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">{{ __('No logs available') }}</p>
            @endforelse
        </div>
    </div>
</div>
