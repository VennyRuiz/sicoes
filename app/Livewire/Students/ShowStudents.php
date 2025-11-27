<?php

namespace App\Livewire\Students;

use Livewire\Component;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Livewire\Attributes\On;

class ShowStudents extends Component
{
    use HasFactory;
    public $search="";
    public $id=1;

    // protected $listeners = ['render' => 'render'];

    #[On('render')]
    public function render()
    {
        if ($this->search)
            $students = Student::where('full_name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('id', 'LIKE', (int) $this->search)
                ->orderBy('id', 'desc')
                ->get();
        else
            $students = Student::where('id', 'LIKE', "");

        return view('livewire.students.show-students', compact('students'));
    }

}
