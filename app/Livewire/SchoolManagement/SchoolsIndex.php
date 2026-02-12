<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\School;
use Livewire\WithPagination;

class SchoolsIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $governorate = '';
    public $type = 'all_grades';

    // Edit Modal Properties
    public $isOpen = false;
    public $schoolId = null;
    public $name = '';
    public $address = '';
    public $school_governorate = '';
    public $school_type = '';
    public $status = 'Active';

    // Delete Modal Properties
    public $isDeleteOpen = false;
    public $deleteSchoolId = null;
    public $deleteSchoolName = '';

    protected $queryString = ['search', 'governorate', 'type'];

    protected $rules = [
        'name' => 'required|string|max:255',
        'address' => 'required|string',
        'school_governorate' => 'nullable|string',
        'school_type' => 'nullable|string',
        'status' => 'required|string|in:Active,Inactive',
    ];

    public function edit($id)
    {
        if (!auth()->user()->can('schools.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل بيانات الفرع.');
            return;
        }
        $school = School::findOrFail($id);
        $this->schoolId = $id;
        $this->name = $school->name;
        $this->address = $school->address;
        $this->school_governorate = $school->governorate;
        $this->school_type = $school->type;
        $this->status = $school->status ?? 'Active';
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->schoolId = null;
        $this->name = '';
        $this->address = '';
        $this->school_governorate = '';
        $this->school_type = '';
        $this->status = 'Active';
    }

    public function update()
    {
        if (!auth()->user()->can('schools.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتحديث بيانات الفرع.');
            return;
        }
        $this->validate();

        $school = School::find($this->schoolId);
        $school->update([
            'name' => $this->name,
            'address' => $this->address,
            'governorate' => $this->school_governorate,
            'type' => $this->school_type,
            'status' => $this->status,
        ]);

        $this->closeModal();
        session()->flash('success', 'تم تحديث بيانات الفرع بنجاح');
    }

    public function confirmDelete($id)
    {
        if (!auth()->user()->can('schools.delete')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لحذف الفروع.');
            return;
        }
        $school = School::findOrFail($id);
        $this->deleteSchoolId = $id;
        $this->deleteSchoolName = $school->name;
        $this->isDeleteOpen = true;
    }

    public function closeDeleteModal()
    {
        $this->isDeleteOpen = false;
        $this->deleteSchoolId = null;
        $this->deleteSchoolName = '';
    }

    public function delete()
    {
        if (!auth()->user()->can('schools.delete')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لحذف الفروع.');
            return;
        }
        $school = School::findOrFail($this->deleteSchoolId);
        
        // Check for related records to avoid integrity constraint violations
        if ($school->students()->exists()) {
            session()->flash('error', 'لا يمكن حذف الفرع لوجود طلاب مسجلين به');
            $this->closeDeleteModal();
            return;
        }

        if ($school->submissions()->exists()) {
            session()->flash('error', 'لا يمكن حذف الفرع لوجود طلبات التحاق مرتبطة به');
            $this->closeDeleteModal();
            return;
        }

        if ($school->users()->exists()) {
            session()->flash('error', 'لا يمكن حذف الفرع لوجود مستخدمين مرتبطين به');
            $this->closeDeleteModal();
            return;
        }

        $school->delete();
        $this->closeDeleteModal();
        session()->flash('success', 'تم حذف الفرع بنجاح');
    }

    public function render()
    {
        $schools = School::filter([
            'search' => $this->search,
            'governorate' => $this->governorate,
            'type' => $this->type,
        ])->paginate(20);

        return view('livewire.SchoolManagement.schools-index', [
            'schools' => $schools
        ]);
    }
}