<?php

namespace App\Livewire\BadNotes;

use Livewire\Component;
use App\Models\Student;
use App\Models\Note;
use App\Models\User;
use App\Models\Notetype;
use App\Models\Classroom;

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
    
    protected $rules = [
        'title'       => 'required|min:5',
        'body'        => 'required',
        'revised'     => ''
    ];

    public function mount(Student $studentid)
    {
        $notetypes = Notetype::All();

        $this->studentid = $studentid->id;
        $student = Student::find($this->studentid);
        
        $notes = $student->notes->sortBy([['notetype_id', 'asc'], ['updated_at', 'desc']])->groupBy('notetype_id');
        return view('livewire.bad-notes.show-badnotes', compact('student', 'notes', 'notetypes'));
    }
    
    public function render(Student $studentid)
    {
        $notetypes = Notetype::All();
        
        // $this->studentid = $studentid->id;
        $student = Student::find($this->studentid);
        
        $notes = $student->notes->sortBy([['notetype_id', 'asc'], ['updated_at', 'desc']])->groupBy('notetype_id');
        return view('livewire.bad-notes.show-badnotes', compact('student', 'notes', 'notetypes'));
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

        $this->reset('badnotemodal', 'title', 'body', 'revised');

        $this->dispatch('render');

        //Despachar evento Alert
        $this->dispatch('showalert');


    }


}
