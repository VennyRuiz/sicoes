<?php

namespace App\Livewire\BadNotes;

use Livewire\Component;
use App\Models\Student;
use App\Models\Note;
use App\Models\School_year;
use App\Models\User;
use App\Models\Notetype;
use App\Models\Classroom;
use App\Models\Shift;
use App\Models\Group;
use Illuminate\Support\Facades\Storage;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Livewire\Attributes\On;

class LastNotes extends Component
{
    use HasFactory;
    
    public $studentid;
    public $revised=false;
    public $notetype_id = 0;
    public $totalnotes = 0;
    public $notecount = [];
    public $notesbytype = [];
    public $notetype;
    public $active_school_year="";
    public $x;
    public $sexo;
    public $days=1;
    public $varnotetype;
    public $shift;
    public $group;

    public function mount()
    {
        $notetypes = Notetype::All();

        // $groups = Shift::when;
        
        $active_school_year = School_year::where('status', 'A')->value('name');
        $this->active_school_year = School_year::where('status', 'A')->value('name');

            $notes = Note::with(['student', 'notetype'])
            ->where('created_at', '>=', Carbon::now()->subDays($this->days))
            ->when($this->notetype_id != "0", function ($notes) {
                return $notes->where('notetype_id', $this->notetype_id); })
            ->get()
            ->groupBy(function($note) {
                return $note->notetype->name; // La llave será el nombre del tipo
            });

        // dd($notes);

        return view('livewire.bad-notes.last-notes', compact('notes', 'notetypes', 'active_school_year'));
    }

    public function render()
    {
         $notetypes = Notetype::All();
        
        $active_school_year = School_year::where('status', 'A')->value('name');
        $this->active_school_year = School_year::where('status', 'A')->value('name');

            $notes = Note::with(['student', 'notetype'])
            ->where('created_at', '>=', Carbon::now()->subDays($this->days))
            ->when($this->notetype_id != "0", function ($notes) {
                return $notes->where('notetype_id', $this->notetype_id); })
            ->get()
            ->groupBy(function($note) {
                return $note->notetype->name; // La llave será el nombre del tipo
            });


        return view('livewire.bad-notes.last-notes', compact('notes', 'notetypes', 'active_school_year'));
    }
}
