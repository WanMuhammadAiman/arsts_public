<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileForm extends Component
{
    public $name, $email, $password, $current_password, $inputKey;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->inputKey = uniqid();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|max:255|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6',
            'current_password' => 'required',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The current password is incorrect.');
            return;
        }

        $user->name = $this->name;
        $user->email = $this->email;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        $this->reset('password', 'current_password');
        $this->inputKey = uniqid();
        $this->dispatch('refreshProfile');
        session()->flash('message', 'Profile updated successfully.');
        // $this->dispatch('close-modal'); // Optional
    }

    public function render()
    {
        return view('livewire.auth.profile-form');
    }
}
