<?php

namespace App\Livewire\AdmissionRegistration;

use Livewire\Component;
use App\Models\Submission;
use App\Models\School;
use App\Models\Grade;
use Livewire\WithPagination;

use Livewire\Attributes\Computed;

class SchoolStudents extends Component
{
    use WithPagination;

    public $search = '';
    public $school_id = '';
    public $grade_id = '';
    public $fromDate;
    public $toDate;

    public $sortField = 'student_name';
    public $sortDirection = 'asc';
    public $studentIdToDelete = null;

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

    protected $queryString = [
        'search' => ['except' => ''],
        'school_id' => ['except' => ''],
        'grade_id' => ['except' => ''],
        'fromDate' => ['except' => ''],
        'toDate' => ['except' => ''],
        'sortField' => ['except' => 'student_name'],
        'sortDirection' => ['except' => 'asc'],
    ];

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

    public function updatingFromDate()
    {
        $this->resetPage();
    }

    public function updatingToDate()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'school_id', 'grade_id', 'sortField', 'sortDirection']);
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

    public function confirmDeleteStudent($id)
    {
        $this->studentIdToDelete = $id;
    }

    public function deleteStudent()
    {
        abort_unless(auth()->user()->can('submissions.delete'), 403);

        if ($this->studentIdToDelete) {
            $student = Submission::findOrFail($this->studentIdToDelete);
            $student->delete();
            $this->studentIdToDelete = null;
            session()->flash('success', 'تم حذف الطالب بنجاح');
        }
    }

    public function render()
    {
        $students = Submission::where('status', 'accepted')
            ->where('payment_status', 'paid')
            ->filter([
                'search' => $this->search,
                'school_id' => $this->school_id,
                'grade_id' => $this->grade_id,
                'from_date' => $this->fromDate,
                'to_date' => $this->toDate,
            ])
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(20);

        return view('livewire.AdmissionRegistration.school-students', [
            'students' => $students,
        ]);
    }
}
