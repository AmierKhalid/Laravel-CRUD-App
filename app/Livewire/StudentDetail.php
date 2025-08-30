<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Students;

class StudentDetail extends Component
{
    public $student;

    public function mount($id)
    {
        $this->student = Students::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.student-detail');
    }
} 