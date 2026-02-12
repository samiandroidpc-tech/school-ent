<?php

namespace App\Livewire\AdmissionRegistration;

use Livewire\Component;
use App\Models\Submission;
use App\Models\School;
use App\Models\Grade;
use Livewire\WithPagination;

use Livewire\Attributes\Computed;

class SubmissionsIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $school_id = '';
    public $grade_id = '';
    public $submission_stage = '';
    public $status = 'waiting';
    public $payment_status = '';
    public $fromDate;
    public $toDate;

    public $sortField = 'created_at';
    public $sortDirection = 'asc';

    public function mount()
    {
        $this->fromDate = now()->startOfYear()->format('Y-m-d');
        $this->toDate = now()->endOfYear()->format('Y-m-d');
    }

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

    // Modal Properties
    public $isReviewOpen = false;
    public $selectedSubmission;
    public $newStatus, $newNotes, $studentInterviewResult, $fatherInterviewResult, $newSubmissionStage, $newPaymentStatus;
    public $submissionIdToDelete = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'school_id' => ['except' => ''],
        'grade_id' => ['except' => ''],
        'submission_stage' => ['except' => ''],
        'status' => ['except' => 'waiting'],
        'payment_status' => ['except' => ''],
        'fromDate' => ['except' => ''],
        'toDate' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'asc'],
    ];

    public function openReview($id)
    {
        $submission = Submission::findOrFail($id);
        $this->selectedSubmission = $submission->toArray();
        $this->selectedSubmission['school_name'] = $submission->school->name;
        $this->selectedSubmission['grade_name'] = $submission->grade->name;
        $this->selectedSubmission['age_text'] = $submission->age_text;
        
        $this->newStatus = $submission->status;
        $this->newNotes = $submission->notes;
        $this->studentInterviewResult = $submission->student_interview_result;
        $this->fatherInterviewResult = $submission->father_interview_result;
        $this->newSubmissionStage = $submission->submission_stage;
        $this->newPaymentStatus = $submission->payment_status;
        
        $this->isReviewOpen = true;
    }

    public function closeReview()
    {
        $this->isReviewOpen = false;
        $this->reset(['selectedSubmission', 'newStatus', 'newNotes', 'studentInterviewResult', 'fatherInterviewResult', 'newSubmissionStage', 'newPaymentStatus']);
    }

    public function saveReview()
    {
        if (!auth()->user()->can('submissions.edit') || !auth()->user()->can('submissions.move.' . $this->newStatus)) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية الكافية لتنفيذ هذا الإجراء.');
            return;
        }
        
        $submission = Submission::findOrFail($this->selectedSubmission['id']);
        $submission->update([
            'status' => $this->newStatus,
            'notes' => $this->newNotes,
            'student_interview_result' => $this->studentInterviewResult,
            'father_interview_result' => $this->fatherInterviewResult,
            'submission_stage' => $this->newSubmissionStage,
            'payment_status' => $this->newPaymentStatus,
        ]);

        $this->closeReview();
        session()->flash('success', 'تم تحديث بيانات الطلب بنجاح');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSchoolId()
    {
        $this->resetPage();
    }

    public function updatingGradeId()
    {
        $this->resetPage();
    }

    public function updatingSubmissionStage()
    {
        $this->resetPage();
    }

    public function updatingFromDate()
    {
        $this->resetPage();
    }

    public function updatingToDate()
    {
        $this->resetPage();
    }

    public function setStatus($status)
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function updateStatus($id, $newStatus)
    {
        abort_unless(auth()->user()->can('submissions.edit'), 403);
        abort_unless(auth()->user()->can('submissions.move.' . $newStatus), 403);
        
        $submission = Submission::findOrFail($id);
        $submission->status = $newStatus;
        $submission->save();

        session()->flash('success', 'تم تحديث حالة الطلب بنجاح');
    }

    public function togglePaymentStatus($id)
    {
        abort_unless(auth()->user()->can('submissions.edit'), 403);
        $submission = Submission::findOrFail($id);
        $submission->payment_status = $submission->payment_status === 'paid' ? 'pending' : 'paid';
        $submission->save();

        session()->flash('success', 'تم تحديث حالة الدفع بنجاح');
    }

    public function resetFilters()
    {
        $this->reset(['search', 'school_id', 'grade_id', 'submission_stage', 'payment_status', 'sortField', 'sortDirection']);
        $this->fromDate = now()->startOfYear()->format('Y-m-d');
        $this->toDate = now()->endOfYear()->format('Y-m-d');
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function confirmDeleteSubmission($id)
    {
        $this->submissionIdToDelete = $id;
    }

    public function deleteSubmission()
    {
        abort_unless(auth()->user()->can('submissions.delete'), 403);

        if ($this->submissionIdToDelete) {
            $submission = Submission::findOrFail($this->submissionIdToDelete);
            $submission->delete();
            $this->submissionIdToDelete = null;
            session()->flash('success', 'تم حذف الطلب بنجاح');
        }
    }

    public function render()
    {
        $filters = [
            'search' => $this->search,
            'school_id' => $this->school_id,
            'grade_id' => $this->grade_id,
            'submission_stage' => $this->submission_stage,
            'from_date' => $this->fromDate,
            'to_date' => $this->toDate,
        ];

        // Validate sort field and direction
        $allowedSortFields = ['created_at', 'student_name', 'national_id', 'status', 'payment_status'];
        $sortField = in_array($this->sortField, $allowedSortFields) ? $this->sortField : 'created_at';
        $sortDirection = in_array(strtolower($this->sortDirection), ['asc', 'desc']) ? $this->sortDirection : 'asc';

        // Get counts for tabs based on current filters (except status)
        $counts = Submission::filter($filters)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $query = Submission::filter($filters)
            ->where('status', $this->status);

        if ($this->status === 'accepted' && $this->payment_status !== '') {
            $query->where('payment_status', $this->payment_status);
        }

        $submissions = $query->orderBy($sortField, $sortDirection)
            ->paginate(50);

        return view('livewire.AdmissionRegistration.submissions-index', [
            'submissions' => $submissions,
            'counts' => $counts,
        ]);
    }
}
