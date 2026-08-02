<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Visit
            'diagnosis' => ['required', 'string', 'max:1000'],
            'treatment_plan' => ['required', 'string', 'max:2000'],
            'attachment_url' => ['nullable', 'url'],
            'finalized_at' => ['nullable', 'date', 'after_or_equal:today'],

            // Prescriptions
            'prescriptions' => ['required', 'array', 'min:1'],

            'prescriptions.*.medication_name' => [
                'required',
                'string',
                'max:255',
            ],

            'prescriptions.*.dosage' => [
                'required',
                'string',
                'max:100',
            ],

            'prescriptions.*.frequency' => [
                'required',
                'string',
                'max:100',
            ],
        ];
    }
}
