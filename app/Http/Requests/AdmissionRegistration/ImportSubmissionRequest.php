<?php

namespace App\Http\Requests\AdmissionRegistration;

use Illuminate\Foundation\Http\FormRequest;

class ImportSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:csv,txt|mimetypes:text/csv,text/plain,application/csv,application/vnd.ms-excel|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'يرجى اختيار ملف للرفع',
            'file.file' => 'الملف المرفوع غير صالح',
            'file.max' => 'حجم الملف لا يجب أن يتجاوز 5 ميجابايت',
        ];
    }
}
