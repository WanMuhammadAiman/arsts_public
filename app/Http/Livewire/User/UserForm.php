<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserForm extends Component
{
    public $name;
    public $email;
    public $password;
    public $role;
    public $model_id;

    protected $listeners = [
        'getModelId'
    ];

    public function mount($model_id = null)
{
    $this->model_id = $model_id;

    if ($this->model_id) {
        $this->loadUser();
    }
}
    public function getModelId($model_id)
    {
        $user = User::find($model_id);

        if ($user) {
            $this->model_id = $user->id;
            $this->name     = $user->name;
            $this->email    = $user->email;
            $this->role     = $user->role;
        }
    }

public function loadUser()
{
    $user = User::find($this->model_id);

    if ($user) {
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
    }
}
    public function store()
    {
        if ($this->model_id) {
            $this->validate([
                'name'  => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                'role'  => 'required',
            ]);

            $user        = User::find($this->model_id);
            $user->name  = $this->name;
            $user->email = $this->email;

            if (!empty($this->password)) {
                $this->validate([
                    'password' => 'required|string|min:6',
                ]);
                $user->password = Hash::make($this->password);
            }

            $user->role = $this->role;
            $user->save();

            session()->flash('message', 'User successfully updated');
        } else {
            $this->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6',
                'role'     => 'required',
            ]);

            User::create([
                'name'     => $this->name,
                'email'    => $this->email,
                'password' => Hash::make($this->password),
                'role'     => $this->role,
            ]);

            session()->flash('message', 'New user successfully added');
        }

        $this->resetFields();
        $this->dispatch('refreshParent');
    }

    public function cancelUpdate()
    {
        $this->resetFields();
    }

    private function resetFields()
    {
        $this->name     = null;
        $this->email    = null;
        $this->password = null;
        $this->role     = null;
        $this->model_id = null;
    }

    public function render()
    {
        return view('livewire.user.user-form');
    }
}
