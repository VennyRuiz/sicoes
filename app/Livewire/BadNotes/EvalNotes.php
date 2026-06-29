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

class EvalNotes extends Component
{

    use HasFactory;

    public $studentid;
    public $revised = false;
    public $notetype_id = 0;
    public $totalnotes = 0;
    public $notecount = [];
    public $notesbytype = [];
    public $notetype;
    public $active_school_year = "";
    public $x;
    public $sexo;
    public $days = 1;
    public $varnotetype;
    public $shift;
    public $group;
    public $enotemodal = false;
    public $notaId = 0;
    public $nota = [];
    public $numNote = 0;
    // public $noteEditId;
    public $noteEdit = [
        'title'       => 'P1',
        'body'        => 'Body1',
        'minuspoints' => ""
    ];
    // public $minuspoints = '3';
    public $unoteId = 0;

    public function mount()
    {
        $notetypes = Notetype::All();

        // $groups = Shift::when;

        $active_school_year = School_year::where('status', 'A')->value('name');
        $this->active_school_year = School_year::where('status', 'A')->value('name');

        $notes = Note::with(['student', 'notetype'])
            ->whereNull('minuspoints')
            ->get()
            ->groupBy(function ($note) {
                return $note->notetype->name; // La llave será el nombre del tipo
            });

        return view('livewire.bad-notes.eval-notes', compact('notes', 'notetypes', 'active_school_year'));
    }


    public function render()
    {
        $notetypes = Notetype::All();

        $active_school_year = School_year::where('status', 'A')->value('name');
        $this->active_school_year = School_year::where('status', 'A')->value('name');

        $notes = Note::with(['student', 'notetype'])
            ->whereNull('minuspoints')
            ->get()
            ->groupBy(function ($note) {
                return $note->notetype->name; // La llave será el nombre del tipo
            });

        return view('livewire.bad-notes.eval-notes', compact('notes', 'notetypes', 'active_school_year'));
    }

    public function editnote($notaId)
    {

        // dd($notaId);
        $this->enotemodal = true;

        $enote = Note::find($notaId);

        $this->unoteId = $enote->id;

        $this->noteEdit = [
            'title'         => $enote->title,
            'body'          => $enote->body,
            'minuspoints'   => ''
        ];
    }

    public function updatenote()
    {
        $validatedData = $this->validate([
            'noteEdit.title' => 'required|string|max:255',
            'noteEdit.body' => 'required|string|min:15',
            'noteEdit.minuspoints' => 'required|integer|min:0|max:5',
        ],[],[
            'noteEdit.title' => 'Título',
            'noteEdit.body'  => 'Contenido',
            'noteEdit.minuspoints' => 'Puntos Menos',
        ]);

        $note = Note::findOrFail($this->unoteId);

        $note->update($validatedData['noteEdit']);

        $notes = Note::with(['student', 'notetype'])
            ->whereNull('minuspoints')
            ->get()
            ->groupBy(function ($note) {
                return $note->notetype->name; // La llave será el nombre del tipo
            });

        $this->enotemodal = false;

        session()->flash('message', 'Nota actualizada con éxito.');
    }

    #[On('destroynote')]
    public function destroynote($notaId)
    {
        $note = Note::findOrFail($notaId);

        if($note) {
            $note->delete();
        }

        $notes = Note::with(['student', 'notetype'])
            ->whereNull('minuspoints')
            ->get()
            ->groupBy(function ($note) {
                return $note->notetype->name; // La llave será el nombre del tipo
            });
    }
}
