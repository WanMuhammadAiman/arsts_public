<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class ResetPassword extends Component
{
    public $token;
    public $email;
    public $password;
    public $passwordConfirmation;
    public $status = '';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:8|same:passwordConfirmation',
        'passwordConfirmation' => 'required'
    ];

    public function mount($token)
    {
        $this->token = $token;
    }

    public function resetPassword()
    {

        $this->validate();

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->passwordConfirmation,
                'token' => $this->token,
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );
        if ($status === Password::PASSWORD_RESET) {
            session()->flash('status', 'Your password has been reset successfully.');
            return redirect()->route('login');
        }

        $this->addError('email', __($status));
    }


    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
