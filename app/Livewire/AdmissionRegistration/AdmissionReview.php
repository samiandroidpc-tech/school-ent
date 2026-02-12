<?php

namespace App\Livewire\AdmissionRegistration;

use Livewire\Component;
use App\Models\Submission;
use Illuminate\Http\Request;

class AdmissionReview extends Component
{
    public $submissionId;
    public $submission;
    public $return_status;

    // Form fields
    public $status;
    public $submission_stage;
    public $payment_status;
    public $birth_certificate = false;
    public $student_interview_result;
    public $father_interview_result;
    public $notes;

    protected $rules = [
        'status' => 'required|string|in:re-interview,waiting,interview,review,accreditation,accepted,rejected',
        'submission_stage' => 'required|string|in:stage_1,stage_2,stage_3',
        'payment_status' => 'required|string|in:pending,paid',
        'birth_certificate' => 'nullable|boolean',
        'student_interview_result' => 'nullable|integer|min:0|max:100',
        'father_interview_result' => 'nullable|integer|min:0|max:100',
        'notes' => 'nullable|string|max:1000',
    ];

    public function updatedBirthCertificate($value)
    {
        $this->birth_certificate = filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public function mount($id, Request $request)
    {
        $this->submissionId = $id;
        $this->return_status = $request->get('return_status');
        
        $this->loadSubmission();
    }

    public function loadSubmission()
    {
        $this->submission = Submission::with(['school', 'grade'])->findOrFail($this->submissionId);
        
        $this->status = $this->submission->status;
        $this->submission_stage = $this->submission->submission_stage;
        $this->payment_status = $this->submission->payment_status;
        $this->birth_certificate = (bool) $this->submission->birth_certificate;
        $this->student_interview_result = $this->submission->student_interview_result;
        $this->father_interview_result = $this->submission->father_interview_result;
        $this->notes = $this->submission->notes;
    }

    public function updateStatus()
    {
        if (!auth()->user()->can('submissions.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل بيانات الطلب.');
            return;
        }
        $this->validate();

        if (!auth()->user()->can('submissions.move.' . $this->status)) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لنقل الطلب إلى هذه الحالة.');
            return;
        }

        $this->submission->update([
            'status' => $this->status,
            'submission_stage' => $this->submission_stage,
            'payment_status' => $this->payment_status,
            'birth_certificate' => filter_var($this->birth_certificate, FILTER_VALIDATE_BOOLEAN),
            'student_interview_result' => $this->student_interview_result,
            'father_interview_result' => $this->father_interview_result,
            'notes' => $this->notes,
        ]);

        session()->flash('success', 'تم تحديث بيانات الطلب بنجاح');

        $redirectUrl = '/students/submissions';
        if ($this->return_status) {
            $redirectUrl .= '?status=' . $this->return_status;
        }

        return redirect($redirectUrl);
    }

    public function render()
    {
        return view('livewire.AdmissionRegistration.admission-review');
    }
}
