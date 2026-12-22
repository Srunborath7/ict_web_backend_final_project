<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function showLogin(){
        return view('login');
    }

    public function login(Request $req){
        $credentials = $req->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
        if (Auth::attempt($credentials, $req->boolean('remember'))){
            $req->session() -> regenerate();
            return redirect() ->intended(route('dashboard'));
        }

        return back() -> withErrors(['email' => 'Invalid email or password']) -> onlyInput('email');
    }

    public function showRegister(){
        return view('register');
    }

    public function register(Request $req){
        $validated = $req->validate([
            'first_name' => 'required | string | max:100',
            'last_name' => 'required | string | max:100',
            'email' => 'required | email | max:255 | unique:users,email',
            'role' => 'required | string',
            'password' => 'required | string | min:6 | confirmed',
            'terms' => 'accepted'
        ]);

        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => bcrypt($validated['password']),
        ]);
        Auth::login($user);
        return redirect() -> route('dashboard');
    }
}
