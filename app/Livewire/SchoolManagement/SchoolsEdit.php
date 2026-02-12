<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\School;

class SchoolsEdit extends Component
{
    public $schoolId;
    public $name;
    public $governorate;
    public $type;
    public $address;
    public $status;

    protected $rules = [
        'name' => 'required|string|max:255',
        'governorate' => 'nullable|string|max:255',
        'type' => 'nullable|string|max:50',
        'address' => 'required|string',
        'status' => 'required|string|in:Active,Inactive',
    ];

    public function mount($id)
    {
        $this->schoolId = $id;
        $school = School::findOrFail($id);
        
        $this->name = $school->name;
        $this->governorate = $school->governorate;
        $this->type = $school->type;
        $this->address = $school->address;
        $this->status = $school->status ?? 'Active';
    }

    public function update()
    {
        if (!auth()->user()->can('schools.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل بيانات الفرع.');
            return;
        }
        $this->validate();

        $school = School::findOrFail($this->schoolId);
        $school->update([
            'name' => $this->name,
            'governorate' => $this->governorate,
            'type' => $this->type,
            'address' => $this->address,
            'status' => $this->status,
        ]);

        session()->flash('success', 'تم تحديث بيانات الفرع بنجاح');

        return redirect()->route('schools.index');
    }

    public function render()
    {
        return view('livewire.SchoolManagement.schools-edit');
    }
}
