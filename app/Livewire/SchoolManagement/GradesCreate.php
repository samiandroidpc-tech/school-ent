<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\Grade;

class GradesCreate extends Component
{
    public $name = '';
    public $level = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'level' => 'required|integer|min:1',
    ];

    public function save()
    {
        if (!auth()->user()->can('grades.create')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لإضافة مراحل دراسية جديدة.');
            return;
        }
        $this->validate();

        Grade::create([
            'name' => $this->name,
            'level' => $this->level,
        ]);

        session()->flash('success', 'تم إضافة المرحلة الدراسية بنجاح');

        return redirect()->route('grades.index');
    }

    public function render()
    {
        return view('livewire.SchoolManagement.grades-create');
    }
}
