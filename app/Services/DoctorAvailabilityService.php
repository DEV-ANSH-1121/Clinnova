<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\DoctorAvailability;
use Carbon\Carbon;

class DoctorAvailabilityService
{
    /**
     * Generate availability for a full year
     */
    public function generateYearlyAvailability(Doctor $doctor, int $year, array $workingDays, array $exceptions = []): DoctorAvailability
    {
        $availabilityData = [
            'working_days' => $workingDays,
            'exceptions' => $exceptions,
        ];

        return DoctorAvailability::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'year' => $year,
            ],
            [
                'availability_data' => $availabilityData,
            ]
        );
    }

    /**
     * Check if doctor is available on a specific date and time
     */
    public function isAvailable(Doctor $doctor, Carbon $date, ?string $time = null): bool
    {
        $year = $date->year;
        $availability = $doctor->getAvailabilityForYear($year);

        if (!$availability) {
            return false;
        }

        $data = $availability->availability_data;
        $dayName = strtolower($date->format('l')); // monday, tuesday, etc.

        // Check if day is a working day
        if (!isset($data['working_days'][$dayName]) || !$data['working_days'][$dayName]['enabled']) {
            return false;
        }

        // Check exceptions
        $dateString = $date->format('Y-m-d');
        foreach ($data['exceptions'] ?? [] as $exception) {
            if ($exception['date'] === $dateString) {
                if ($exception['type'] === 'holiday') {
                    return false;
                }
                if ($exception['type'] === 'unavailable' && $time) {
                    foreach ($exception['hours'] ?? [] as $hourRange) {
                        [$start, $end] = explode('-', $hourRange);
                        if ($time >= $start && $time <= $end) {
                            return false;
                        }
                    }
                }
            }
        }

        // Check time if provided
        if ($time) {
            $dayConfig = $data['working_days'][$dayName];
            if ($time < $dayConfig['start'] || $time > $dayConfig['end']) {
                return false;
            }

            // Check breaks
            foreach ($dayConfig['breaks'] ?? [] as $break) {
                if ($time >= $break['start'] && $time <= $break['end']) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get available time slots for a date
     */
    public function getAvailableSlots(Doctor $doctor, Carbon $date): array
    {
        if (!$this->isAvailable($doctor, $date)) {
            return [];
        }

        $year = $date->year;
        $availability = $doctor->getAvailabilityForYear($year);
        if (!$availability) {
            return [];
        }

        $data = $availability->availability_data;
        $dayName = strtolower($date->format('l'));
        $dayConfig = $data['working_days'][$dayName] ?? null;

        if (!$dayConfig || !$dayConfig['enabled']) {
            return [];
        }

        $slots = [];
        $start = Carbon::parse($date->format('Y-m-d') . ' ' . $dayConfig['start']);
        $end = Carbon::parse($date->format('Y-m-d') . ' ' . $dayConfig['end']);
        $interval = 30; // 30 minutes interval

        $current = $start->copy();
        while ($current < $end) {
            $timeString = $current->format('H:i');

            // Check if time is in a break
            $inBreak = false;
            foreach ($dayConfig['breaks'] ?? [] as $break) {
                if ($timeString >= $break['start'] && $timeString <= $break['end']) {
                    $inBreak = true;
                    break;
                }
            }

            // Check exceptions
            $dateString = $date->format('Y-m-d');
            $inException = false;
            foreach ($data['exceptions'] ?? [] as $exception) {
                if ($exception['date'] === $dateString && $exception['type'] === 'unavailable') {
                    foreach ($exception['hours'] ?? [] as $hourRange) {
                        [$exStart, $exEnd] = explode('-', $hourRange);
                        if ($timeString >= $exStart && $timeString <= $exEnd) {
                            $inException = true;
                            break;
                        }
                    }
                }
            }

            if (!$inBreak && !$inException) {
                $slots[] = $timeString;
            }

            $current->addMinutes($interval);
        }

        return $slots;
    }
}
