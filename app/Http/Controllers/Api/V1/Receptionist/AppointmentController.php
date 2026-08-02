<?php

namespace App\Http\Controllers\Api\V1\Receptionist;

use App\Http\Controllers\Controller;
use App\Http\Requests\Receptionist\RejectAppointmentRequest;
use App\Http\Resources\AppointmentDetailsResource;
use App\Models\Appointment;
use App\Services\ReceptionistAppointmentService;

class AppointmentController extends Controller
{
    public function __construct(
        protected ReceptionistAppointmentService $appointmentService
    ) {
    }

    public function index()
    {
        $appointments = Appointment::with([
            'patient.user',
            'doctor.user',
        ])
            ->latest('scheduled_at')
            ->paginate(15);

        return AppointmentDetailsResource::collection($appointments);
    }

    public function show(Appointment $appointment)
    {
        $appointment->load([
            'patient.user',
            'doctor.user',
            'visit.prescriptions',
        ]);

        return new AppointmentDetailsResource($appointment);
    }

    public function confirm(Appointment $appointment)
    {
        $appointment = $this->appointmentService->confirm($appointment);

        return response()->json([
            'message' => 'Appointment confirmed successfully.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }

    public function reject(
        RejectAppointmentRequest $request,
        Appointment $appointment
    ) {
        $appointment = $this->appointmentService->reject(
            $appointment,
            $request->validated()
        );

        return response()->json([
            'message' => 'Appointment rejected successfully.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }

    public function checkIn(Appointment $appointment)
    {
        $appointment = $this->appointmentService->checkIn($appointment);

        return response()->json([
            'message' => 'Patient checked in successfully.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }

    public function markNoShow(Appointment $appointment)
    {
        $appointment = $this->appointmentService->markNoShow($appointment);

        return response()->json([
            'message' => 'Appointment marked as no-show.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }
}
