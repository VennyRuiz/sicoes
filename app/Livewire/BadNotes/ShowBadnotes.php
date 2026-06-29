<?php

namespace App\Livewire\BadNotes;

use Livewire\Component;
use App\Models\Student;
use App\Models\Note;
use App\Models\School_year;
use App\Models\User;
use App\Models\Notetype;
use App\Models\Classroom;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Livewire\Attributes\On;

class ShowBadnotes extends Component
{
    use HasFactory;
    
    public $studentid;
    public $healthmodal = false;
    public $badnotemodal = false;
    public $title, $body;
    public $revised=false;
    public $notetype_id = 1;
    public $totalnotes = 0;
    public $notecount = [];
    public $notesbytype = [];
    public $notetype;
    public $active_school_year="";
    public $x;
    public $sexo;
    
    protected $rules = [
        'title'       => 'required|min:5',
        'body'        => 'required',
        'revised'     => ''
    ];

    public function mount(Student $studentid)
    {
        $notetypes = Notetype::All();
        
        $active_school_year = School_year::where('status', 'A')->value('name');
        $this->active_school_year = School_year::where('status', 'A')->value('name');
        
        $this->studentid = $studentid->id;
        $student = Student::find($this->studentid);

        $this->sexo = substr($student->curp, 10, 1);
        $sexo = $this->sexo;
        
        $notes = $student->notes->sortBy([['notetype_id', 'asc'], ['updated_at', 'desc']])->groupBy('notetype_id');
        return view('livewire.bad-notes.show-badnotes', compact('student', 'notes', 'notetypes', 'active_school_year', 'sexo'));
        }
        
        public function render(Student $studentid)
        {
            $notetypes = Notetype::All();
            
            $active_school_year = School_year::where('status', 'A')->value('name');
            $this->active_school_year = School_year::where('status', 'A')->value('name');
            
            // $this->studentid = $studentid->id;
            $student = Student::find($this->studentid);
            
            $this->sexo = substr($student->curp, 10, 1);
            $sexo = $this->sexo;

            $notes = $student->notes->sortBy([['notetype_id', 'asc'], ['updated_at', 'desc']])->groupBy('notetype_id');
            return view('livewire.bad-notes.show-badnotes', compact('student', 'notes', 'notetypes', 'active_school_year', 'sexo'));
    }

    public function newnote()
    {
        
        $this->validate([
            'notetype_id'=> 'required|exists:notetypes,id',
            'title'      => 'required',
            'body'       => 'required',
        ]);
        
        Note::create([
            'notetype_id'   => $this->notetype_id,
            'title'         => mb_strtoupper($this->title),
            'body'          => mb_strtoupper($this->body),
            'revised'       => $this->revised,
            'student_id'    => (int) $this->studentid,
            'user_id'       => Auth::user()->id
        ]);

        $this->reset('badnotemodal', 'title', 'body', 'revised', 'active_school_year', 'sexo');

        $this->dispatch('render');

        //Despachar evento Alert
        $this->dispatch('showalert');


    }


}
