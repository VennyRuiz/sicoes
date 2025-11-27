<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use App\Models\User;
use Laravel\Jetstream\Role;
use Livewire\Attributes\On;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ShowUsers extends Component
{
    use HasFactory;
    public $search="";
    public $id=1;


    public function mount(){
        $users = User::All();
        return view('livewire.admin.users.show-users', compact('users'));
    }

     #[On('render')]
    public function render()
    {
       if ($this->search)
            $users = User::where('name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('id', 'LIKE', (int) $this->search)
                ->orderBy('id', 'asc')
                ->get();
        else
            $users = User::All();

        return view('livewire.admin.users.show-users', compact('users'));
    }
}
