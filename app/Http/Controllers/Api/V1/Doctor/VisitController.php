<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitRequest;
use App\Models\Appointment;
use App\Models\Visit;
use App\Services\VisitService;
use Illuminate\Http\Request;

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
        return response()->json(['data' => $visits]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVisitRequest $request, Appointment $appointment)
    {
        $visit = $this->visitService->store($appointment, $request->validated());
        return response()->json($visit);
    }

    /**
     * Display the specified resource.
     */
    public function show(Visit $visit)
    {
        $visit->load(['appointment.patient.user', 'prescriptions']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
