<?php

namespace App\Http\Controllers\Api\V1\Receptionist;

use App\Http\Controllers\Controller;
use App\Http\Requests\Receptionist\StorePaymentRequest;
use App\Http\Resources\PaymentDetailsResource;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {
    }

    public function index()
    {
        $payments = Payment::with([
            'invoice.appointment.patient.user',
            'invoice.appointment.doctor.user',
        ])
            ->latest()
            ->paginate(15);

        return PaymentDetailsResource::collection($payments);
    }

    public function show(Payment $payment)
    {
        $payment->load([
            'invoice.appointment.patient.user',
            'invoice.appointment.doctor.user',
        ]);

        return new PaymentDetailsResource($payment);
    }

    public function store(StorePaymentRequest $request, Invoice $invoice)
    {
        $payment = $this->paymentService->store(
            $invoice,
            $request->validated()
        );

        return response()->json([
            'message' => 'Payment recorded successfully.',
            'data' => new PaymentDetailsResource($payment),
        ], 201);
    }
}
