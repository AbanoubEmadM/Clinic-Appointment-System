<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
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
            'diagnosis' => ['required', 'string', 'max:1000'],
            'treatment_plan' => ['required', 'string', 'max:2000'],
            'attachment_url' => ['nullable', 'url'],
            'finalized_at' => ['nullable', 'date'],

            'prescriptions' => ['required', 'array', 'min:1'],

            'prescriptions.*.medication_name' => ['required', 'string'],
            'prescriptions.*.dosage' => ['required', 'string'],
            'prescriptions.*.frequency' => ['required', 'string'],
        ];
    }
}
