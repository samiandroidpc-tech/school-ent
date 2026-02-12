<?php

namespace App\Http\Requests\AdmissionRegistration;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubmissionStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:re-interview,waiting,interview,review,accepted,rejected',
            'submission_stage' => 'required|in:stage_1,stage_2,stage_3',
            'notes' => 'nullable|string',
            'student_interview_result' => 'nullable|integer|min:0|max:100',
            'father_interview_result' => 'nullable|integer|min:0|max:100',
            'birth_certificate' => 'nullable|boolean',
            'payment_status' => 'required|in:pending,paid'
        ];
    }
}
