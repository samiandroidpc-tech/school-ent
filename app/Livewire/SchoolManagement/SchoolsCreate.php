<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\School;

class SchoolsCreate extends Component
{
    public $name = '';
    public $governorate = '';
    public $type = 'all';
    public $address = '';
    public $status = 'Active';

    protected $rules = [
        'name' => 'required|string|max:255',
        'governorate' => 'nullable|string|max:255',
        'type' => 'nullable|string|max:50',
        'address' => 'required|string',
        'status' => 'required|string|in:Active,Inactive',
    ];

    public function save()
    {
        if (!auth()->user()->can('schools.create')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لإضافة فروع جديدة.');
            return;
        }
        $this->validate();

        School::create([
            'name' => $this->name,
            'governorate' => $this->governorate,
            'type' => $this->type,
            'address' => $this->address,
            'status' => $this->status,
        ]);

        session()->flash('success', 'تم إضافة الفرع المدرسي بنجاح');

        return redirect()->route('schools.index');
    }

    public function render()
    {
        return view('livewire.SchoolManagement.schools-create');
    }
}
