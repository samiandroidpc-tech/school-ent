<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;

class InstructionsIndex extends Component
{
    public $search = '';

    public function render()
    {
        return view('livewire.SchoolManagement.instructions-index');
    }
}
