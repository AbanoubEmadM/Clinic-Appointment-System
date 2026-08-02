<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\StoreVisitRequest;
use App\Http\Requests\Doctor\UpdateVisitRequest;
use App\Http\Resources\VisitDetailsResource;
use App\Models\Appointment;
use App\Models\Visit;
use App\Services\VisitService;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected VisitService $visitService
    ){}
    public function index()
    {
        $doctor = auth()->user()->doctor;

        $visits = Visit::whereHas('appointment', function ($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id);
        })
            ->with(['appointment.patient.user', 'prescriptions'])
            ->latest()
            ->paginate();
        return response()->json(['data' => VisitDetailsResource::collection($visits)]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVisitRequest $request, Appointment $appointment)
    {
        $visit = $this->visitService->store($appointment, $request->validated());
        return response()->json(['data' => new VisitDetailsResource($visit)]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Visit $visit)
    {
        $visit->load(['appointment.patient.user', 'prescriptions']);
        return response()->json(['data' => new VisitDetailsResource($visit)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        $visit = $this->visitService->update(
            $visit,
            $request->validated()
        );

        return response()->json([
            'message' => 'Visit updated successfully.',
            'data' => new VisitDetailsResource($visit),
        ]);
    }
}
