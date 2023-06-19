<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    protected $users;
    public $filter;

    public function mount()
    {
        $this->users = User::role('Propietario')->Paginate(25);
    }

    public function render()
    {
        return view('livewire.user.index', ['users'=>$this->users]);
    }

    public function UpdatedFilter($value)
    {
        $this->users = User::role('Propietario')->where('name','like',"%{$this->filter}%")->orWhere('surname','like',"%{$this->filter}%")->Paginate(25);
    }
}
