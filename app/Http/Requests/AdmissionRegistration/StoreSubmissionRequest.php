<?php

namespace App\Http\Requests\AdmissionRegistration;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_name' => 'required|string|max:255',
            'national_id' => 'required|string|digits:14|unique:submissions',
            'school_id' => 'required|exists:schools,id',
            'grade_id' => 'required|exists:grades,id',
            'birth_date' => 'required|date',
            'father_name' => 'required|string',
            'father_national_id' => 'nullable|string|digits:14',
            'father_phone' => 'required|string',
            'email' => 'nullable|email',
            'birth_certificate' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ];
    }
}
