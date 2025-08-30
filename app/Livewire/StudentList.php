<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Students;

class StudentList extends Component
{
    use WithPagination;

    public $search = '';
    protected $queryString = ['search'];

    public function deleteStudent($id)
    {
        Students::find($id)->delete();
        session()->flash('message', 'Student successfully deleted.');
    }

    public function render()
    {
        return view('livewire.student-list', [
            "students" => Students::when($this->search, function($query) {
                return $query->where('name', 'like', '%' . $this->search . '%');
            })->paginate(10)
        ]);
    }
}
