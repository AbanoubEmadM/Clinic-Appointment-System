<?php

namespace App\Http\Requests\Patient;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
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
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'status' => ['required', 'string', 'max:20'],
            'duration_time' => ['required', 'integer'],
            'scheduled_at' => ['required', 'date'],
            'chief_complaint' => ['required', 'string', 'max:255'],
            'cancellation_reason' => ['sometimes', 'string', 'max:255'],
            'checked_in_at' => ['sometimes', 'date', 'date_format:Y-m-d'],
        ];
    }
}
