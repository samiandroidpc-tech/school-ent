<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\Grade;
use Livewire\WithPagination;

class GradesIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $gradeIdToDelete = null;

    protected $queryString = ['search'];

    public function confirmDelete($id)
    {
        $this->gradeIdToDelete = $id;
    }

    public function delete()
    {
        if (!auth()->user()->can('grades.delete')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لحذف المراحل الدراسية.');
            return;
        }

        if ($this->gradeIdToDelete) {
            try {
                Grade::findOrFail($this->gradeIdToDelete)->delete();
                $this->gradeIdToDelete = null;
                session()->flash('success', 'تم حذف المرحلة الدراسية بنجاح');
            } catch (\Exception $e) {
                $this->gradeIdToDelete = null;
                session()->flash('error', 'لا يمكن حذف المرحلة لأنها مرتبطة ببيانات أخرى');
            }
        }
    }

    public function render()
    {
        $grades = Grade::filter(['search' => $this->search])->paginate(20);

        return view('livewire.SchoolManagement.grades-index', [
            'grades' => $grades
        ]);
    }
}
