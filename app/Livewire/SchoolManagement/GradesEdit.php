<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\Grade;

class GradesEdit extends Component
{
    public $gradeId;
    public $name;
    public $level;

    protected $rules = [
        'name' => 'required|string|max:255',
        'level' => 'required|integer|min:1',
    ];

    public function mount($id)
    {
        $this->gradeId = $id;
        $grade = Grade::findOrFail($id);
        
        $this->name = $grade->name;
        $this->level = $grade->level;
    }

    public function update()
    {
        if (!auth()->user()->can('grades.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل بيانات المرحلة الدراسية.');
            return;
        }
        $this->validate();

        $grade = Grade::findOrFail($this->gradeId);
        $grade->update([
            'name' => $this->name,
            'level' => $this->level,
        ]);

        session()->flash('success', 'تم تحديث المرحلة الدراسية بنجاح');

        return redirect()->route('grades.index');
    }

    public function render()
    {
        return view('livewire.SchoolManagement.grades-edit');
    }
}
