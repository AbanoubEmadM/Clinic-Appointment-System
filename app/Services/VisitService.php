<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Visit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VisitService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }
    public function store(Appointment $appointment,array $data)
    {
        return DB::transaction(function () use ($appointment,$data) {
            // 1. Authorization
            if ($appointment->doctor_id !== auth()->user()->doctor->id) {
                abort(403, 'Unauthorized action.');
            }
            // 2. Business rules
            if ($appointment->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'appointment' => 'Only scheduled appointments can have visits',
                ]);
            }
            if ($appointment->visit()->exists()) {
                throw ValidationException::withMessages([
                    'appointment' => 'This appointment already has a visit.',
                ]);
            }
            // 3. Create visit
            $visit = Visit::create([
                'appointment_id' => $appointment->id,
                'diagnosis' => $data['diagnosis'],
                'treatment_plan' => $data['treatment_plan'],
                'examination_notes' => $data['examination_notes'] ?? null,
            ]);
            // 4. Create prescriptions
            foreach ($data['prescriptions'] as $prescription) {
                $visit->prescriptions()->create([
                    'medication_name' => $prescription['medication_name'],
                    'dosage' => $prescription['dosage'],
                    'frequency' => $prescription['frequency'],
                ]);
            }
            // 5. Complete appointment
            $appointment->update([
                'status' => 'completed',
            ]);

            // 6. Generate invoice
            Invoice::create([
                'appointment_id' => $appointment->id,
                'amount' => $appointment->doctor->consultation_fee,
                'issued_at' => now(),
            ]);

            return $visit->load([
                'appointment.patient.user',
                'appointment.doctor.user',
                'prescriptions',
            ]);
        });
    }
    public function update(Visit $visit, array $data): Visit
    {
        return DB::transaction(function () use ($visit, $data) {

            // Make sure the visit belongs to the authenticated doctor
            if ($visit->appointment->doctor_id !== auth()->user()->doctor->id) {
                abort(403, 'Unauthorized.');
            }

            // Update visit
            $visit->update([
                'diagnosis'      => $data['diagnosis'],
                'treatment_plan' => $data['treatment_plan'],
                'attachment_url' => $data['attachment_url'] ?? null,
                'finalized_at'   => $data['finalized_at'] ?? null,
            ]);

            // Remove old prescriptions
            $visit->prescriptions()->delete();

            // Create new prescriptions
            foreach ($data['prescriptions'] as $prescription) {
                $visit->prescriptions()->create($prescription);
            }

            return $visit->load([
                'appointment.patient.user',
                'appointment.doctor.user',
                'prescriptions',
            ]);
        });
    }
}
