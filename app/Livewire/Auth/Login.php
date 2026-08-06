<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Validation\LoginRules;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $username = '';
    public $password = '';
    public $remember = false;

    // Use the base layout which provides the <html> skeleton
    #[Layout('layouts.base')]
    public function render()
    {
        return view('livewire.auth.login');
    }

    public function login()
    {
        $credentials = $this->validate(LoginRules::login());

        $user = User::where('username', $credentials['username'])->first();

        if (! $user || ! Auth::attempt($credentials, $this->remember)) {
            $this->addError('username', 'The login information you entered is incorrect.');
            return;
        }

        if (! $user->is_active) {
            $this->addError('username', 'Your account is deactivated. Please contact an administrator.');
            return;
        }

        session()->regenerate();
        session()->flash('success', 'Welcome back!');
        return $this->redirect(session()->pull('url.intended', route('home')));
    }
}
