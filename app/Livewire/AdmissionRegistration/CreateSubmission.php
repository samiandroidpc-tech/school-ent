<?php

namespace App\Livewire\AdmissionRegistration;

use Livewire\Component;
use App\Models\Submission;
use App\Models\School;
use App\Models\Grade;
use Carbon\Carbon;

use App\Services\AdmissionRegistration\NationalIDService;

use Livewire\Attributes\Computed;

class CreateSubmission extends Component
{
    public $student_name = '';
    public $national_id = '';
    public $school_id = '';
    public $grade_id = '';
    public $birth_date = '';
    public $father_name = '';
    public $father_national_id = '';
    public $father_phone = '';
    public $email = '';
    public $submission_stage = 'stage_1';
    public $birth_certificate = false;
    public $notes = '';

    public $age_display = '';
    public $is_grade_locked = false;
    public $age_error = '';
    public $reference_date_display = '';

    #[Computed]
    public function schools()
    {
        return School::all();
    }

    #[Computed]
    public function grades()
    {
        return Grade::all();
    }

    protected function rules()
    {
        return [
            'student_name' => 'required|string|max:255',
            'national_id' => 'required|string|digits:14|unique:submissions,national_id',
            'school_id' => 'required|exists:schools,id',
            'grade_id' => 'required|exists:grades,id',
            'submission_stage' => 'required|in:stage_1,stage_2,stage_3',
            'birth_date' => 'required|date',
            'father_name' => 'required|string',
            'father_national_id' => 'nullable|string|digits:14',
            'father_phone' => 'required|string',
            'email' => 'nullable|email',
            'birth_certificate' => 'boolean',
            'notes' => 'nullable|string',
        ];
    }

    public function updatedNationalId($value, NationalIDService $service)
    {
        $this->national_id = preg_replace('/[^0-9]/', '', $value);

        if (strlen($this->national_id) === 14) {
            $birthDate = $service->getBirthDateFromID($this->national_id);
            if ($birthDate) {
                $this->birth_date = $birthDate;
                $this->calculateAge($service);
            }
        }
    }

    public function updatedBirthDate(NationalIDService $service)
    {
        $this->calculateAge($service);
    }

    public function calculateAge(NationalIDService $service)
    {
        if (!$this->birth_date) {
            $this->reset(['age_display', 'grade_id', 'is_grade_locked', 'age_error', 'reference_date_display']);
            return;
        }

        $ageData = $service->calculateAgeDetails($this->birth_date);
        $this->age_display = $ageData['formatted'];
        $this->age_error = '';
        $this->reference_date_display = $ageData['reference_date'] ?? '';

        $admissionYears = $ageData['admission_years'] ?? 0;

        if ($admissionYears < 4) {
            $this->age_error = 'عذراً، يجب أن يكون سن الطالب 4 سنوات على الأقل ليتمكن من التقديم.';
            $this->reset(['grade_id', 'is_grade_locked']);
            return;
        }

        $suggestedGradeId = $service->suggestGradeId($admissionYears);
        if ($suggestedGradeId) {
            $this->grade_id = $suggestedGradeId;
            $this->is_grade_locked = true;
        } else {
            $this->is_grade_locked = false;
        }
    }

    public function save()
    {
        if (!auth()->user()->can('submissions.create')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتقديم طلبات جديدة.');
            return;
        }
        
        if ($this->age_error) {
            $this->addError('birth_date', $this->age_error);
            return;
        }

        $this->validate();

        Submission::create([
            'student_name' => $this->student_name,
            'national_id' => $this->national_id,
            'school_id' => $this->school_id,
            'grade_id' => $this->grade_id,
            'submission_stage' => $this->submission_stage,
            'birth_date' => $this->birth_date,
            'father_name' => $this->father_name,
            'father_national_id' => $this->father_national_id,
            'father_phone' => $this->father_phone,
            'email' => $this->email,
            'birth_certificate' => $this->birth_certificate,
            'notes' => $this->notes,
            'status' => 'waiting',
        ]);

        session()->flash('success', 'تم تقديم الطلب بنجاح');
        return redirect()->to('/students/submissions');
    }

    public function render()
    {
        return view('livewire.AdmissionRegistration.create-submission');
    }
}
