<?php

namespace App\Livewire\Pages\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForgotPassword extends Component
{
    public $email;
    public $new_password;
    public $confirm_password;

    public function resetPassword()
    {
        $this->validate([
            'email' => 'required|email|exists:users,email',
            'new_password' => 'required|min:6|same:confirm_password',
        ]);

        $user = User::where('email', $this->email)->first();
        $user->update(['password' => Hash::make($this->new_password)]);

        session()->flash('message', 'Password berhasil direset! Silakan login kembali.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.pages.auth.forgot-password')->layout('layouts.guest');
    }
}
