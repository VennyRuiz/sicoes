<?php

namespace App\Livewire\Students;

use Livewire\Component;
use App\Models\Student;

class CreateStudent extends Component
{
    
    public $openmodal = false;

    public $curp, $name;
    public $priap, $segap, $full_name;

    protected $rules = [
        'curp'      => 'required|min:18|max:18',
        'name'      => 'required',
        'priap'     => 'required',
        'segap'     => '',
    ];

    public function save(){
 
        $this->validate([
            'curp'      => 'required|unique:students|min:18|max:18',
            'name'      => 'required',
            'priap'     => 'required',
            'segap'     => '',
        ],[],[
            'curp' => 'CURP',
            'name' => 'Nombre',
            'priap' => 'Apellido Paterno'
            ]);
            
        Student::create([
            'curp'      => $this->curp,
            'name'      => $this->name,
            'priap'     => $this->priap,
            'segap'     => $this->segap,
            'full_name' => mb_strtoupper(trim($this->priap) . " " . trim($this->segap) . " " . trim($this->name))
        ]);

        $this->reset('openmodal', 'curp', 'priap', 'segap', 'name', 'full_name');

        $this->dispatch('render');

        //Despachar evento Alert
        $this->dispatch('showalert');
        
    }

    public function render()
    {
        return view('livewire.students.create-student');
    }
}
