<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceptionistAppointmentService
{
    public function confirm(Appointment $appointment): Appointment
    {
        if ($appointment->status !== 'pending_confirmation') {
            throw ValidationException::withMessages([
                'appointment' => 'Only pending appointments can be confirmed.',
            ]);
        }

        $appointment->update([
            'status' => 'confirmed',
        ]);

        return $appointment->load([
            'patient.user',
            'doctor.user',
        ]);
    }

    public function reject(Appointment $appointment, array $data): Appointment
    {
        if ($appointment->status !== 'pending_confirmation') {
            throw ValidationException::withMessages([
                'appointment' => 'Only pending appointments can be rejected.',
            ]);
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $data['cancellation_reason'],
        ]);

        return $appointment->load([
            'patient.user',
            'doctor.user',
        ]);
    }

    public function checkIn(Appointment $appointment): Appointment
    {
        if ($appointment->status !== 'confirmed') {
            throw ValidationException::withMessages([
                'appointment' => 'Only confirmed appointments can be checked in.',
            ]);
        }

        if ($appointment->checked_in_at) {
            throw ValidationException::withMessages([
                'appointment' => 'Patient has already checked in.',
            ]);
        }

        $appointment->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        return $appointment->load([
            'patient.user',
            'doctor.user',
        ]);
    }

    public function markNoShow(Appointment $appointment): Appointment
    {
        if ($appointment->status !== 'confirmed') {
            throw ValidationException::withMessages([
                'appointment' => 'Only confirmed appointments can be marked as no-show.',
            ]);
        }

        if ($appointment->scheduled_at->isFuture()) {
            throw ValidationException::withMessages([
                'appointment' => 'Appointment time has not passed yet.',
            ]);
        }

        $appointment->update([
            'status' => 'no_show',
        ]);

        return $appointment->load([
            'patient.user',
            'doctor.user',
        ]);
    }
}
