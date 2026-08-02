<?php

namespace App\Http\Requests\Receptionist;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() &&
            auth()->user()->role === 'receptionist';
    }

    public function rules(): array
    {
        return [

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'cash',
                    'credit_card',
                    'debit_card',
                    'bank_transfer',
                    'wallet',
                ]),
            ],

            'transaction_reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'paid_at' => [
                'nullable',
                'date',
            ],

        ];
    }
}
