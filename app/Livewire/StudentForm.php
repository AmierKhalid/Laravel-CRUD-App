<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Students;

class StudentForm extends Component
{
    public $studentId;
    public $name = "";
    public $age = 18;
    public $grade = 50;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|min:3',
        'age' => 'required|numeric|min:6|max:30',
        'grade' => 'required|numeric|min:0|max:100',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $this->studentId = $id;
            $this->isEdit = true;
            $student = Students::find($id);
            
            if ($student) {
                $this->name = $student->name;
                $this->age = $student->age;
                $this->grade = $student->grade;
            }
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit()
    {
        $validatedData = $this->validate();

        if ($this->isEdit) {
            Students::find($this->studentId)->update($validatedData);
            session()->flash('message', 'Student updated successfully!');
        } else {
            Students::create($validatedData);
            session()->flash('message', 'Student added successfully!');
        }

        return redirect()->to('/');
    }

    public function render()
    {
        return view('livewire.student-form');
    }
}
