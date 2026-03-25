<?php

namespace App\Livewire\Auth;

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
        $credentials = $this->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            session()->flash('success', 'Welcome back!');
            return $this->redirect(session()->pull('url.intended', route('home')));
        }

        $this->addError('username', 'The login information you entered is incorrect.');
    }
}
