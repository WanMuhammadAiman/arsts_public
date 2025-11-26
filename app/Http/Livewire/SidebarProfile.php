<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class SidebarProfile extends Component
{
    public $name;
    public $role;

    protected $listeners = ['refreshProfile' => 'updateProfile'];

    public function mount()
    {
        $this->updateProfile();
    }

    public function updateProfile()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->role = $user->role;
    }

    public function render()
    {
        return view('livewire.sidebar-profile');
    }
}
