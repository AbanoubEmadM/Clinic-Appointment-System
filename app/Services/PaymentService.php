<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function store(Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {

            if ($invoice->status === 'paid') {
                throw ValidationException::withMessages([
                    'invoice' => 'This invoice has already been paid.',
                ]);
            }

            $remainingAmount = $invoice->total_amount - $invoice->payments()->sum('amount');

            if ($data['amount'] > $remainingAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds the remaining balance.',
                ]);
            }

            $payment = $invoice->payments()->create([
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'notes' => $data['notes'] ?? null,
                'paid_at' => $data['paid_at'] ?? now(),
            ]);

            $totalPaid = $invoice->payments()->sum('amount');

            if ($totalPaid == 0) {
                $invoice->update([
                    'status' => 'unpaid',
                ]);
            } elseif ($totalPaid < $invoice->total_amount) {
                $invoice->update([
                    'status' => 'partially_paid',
                ]);
            } else {
                $invoice->update([
                    'status' => 'paid',
                ]);
            }

            return $payment->load([
                'invoice.appointment.patient.user',
                'invoice.appointment.doctor.user',
            ]);
        });
    }
}
