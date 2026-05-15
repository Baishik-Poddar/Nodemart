<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CustomerMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class Myauth extends Controller
{
    public function reg()
    {
        return view('regpage');
    }

    public function regins(Request $r)
    {
        $r->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'pass' => ['required', 'string', Password::min(8)],
        ]);

        $user = new User;
        $user->name = $r->name;
        $user->email = $r->email;
        $user->password = $r->pass;
        $user->save();

        Auth::login($user);

        app(CustomerMailService::class)->sendWelcomeIfNeeded($user->fresh());

        return redirect()->route('store.search')->with('success', 'Welcome, '.$user->name.'!');
    }

    public function login()
    {
        return view('login');
    }

    public function login_check(Request $r)
    {
        $r->validate([
            'email' => ['required', 'email'],
            'pass' => ['required'],
        ]);

        if (! Auth::attempt(['email' => $r->email, 'password' => $r->pass])) {
            return redirect()->route('mylogin')->with('msg', 'Invalid login.');
        }

        app(CustomerMailService::class)->sendWelcomeIfNeeded(Auth::user());

        return redirect()->route('store.search');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('store.home');
    }
}
