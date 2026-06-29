<?php

namespace App\Livewire\Students;

use Livewire\Component;
use App\Models\Student;
use App\Models\School_year;
use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Storage;

class ShowStudents extends Component
{
    use HasFactory;
    public $search="";
    public $id=1;
    public $active_school_year;
    public $sexo;

    // protected $listeners = ['render' => 'render'];

    #[On('render')]
    public function render()
    {
        $active_school_year = School_year::where('status', 'A')->value('name');
        $this->active_school_year = $active_school_year;
        
        if ($this->search)
            $students = Student::where('full_name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('id', 'LIKE', (int) $this->search)
                ->orderBy('id', 'desc')
                ->get();
        else
            $students = Student::where('id', 'LIKE', "");

        return view('livewire.students.show-students', compact('students', 'active_school_year'));
    }

}
