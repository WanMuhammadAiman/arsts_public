<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function mount()
    {
        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('user.index');
        } elseif ($role === 'programmer') {
            return redirect()->route('application.index');
        } elseif ($role === 'lecturer') {
            return redirect()->route('course.index');
        } elseif ($role === 'student') {
            return redirect()->route('course.index');
        }
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
