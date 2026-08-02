<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentDetailsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'amount' => $this->amount,

            'payment_method' => $this->payment_method,

            'transaction_reference' => $this->transaction_reference,

            'notes' => $this->notes,

            'paid_at' => $this->paid_at,

            'invoice' => [

                'id' => $this->invoice->id,

                'total_amount' => $this->invoice->total_amount,

                'status' => $this->invoice->status,

            ],

            'patient' => [

                'id' => $this->invoice->appointment->patient->id,

                'name' => $this->invoice->appointment->patient->full_name,

            ],

            'doctor' => [

                'id' => $this->invoice->appointment->doctor->id,

                'name' => $this->invoice->appointment->doctor->user->full_name,

                'specialty' => $this->invoice->appointment->doctor->specialty,

            ],

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,

        ];
    }
}
