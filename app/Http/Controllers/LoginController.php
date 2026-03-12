<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        $users = User::all();
        return view('login', compact('users'));
    }

    public function login(Request $request)
    {
        $user = User::find($request->user_id);
        
        if ($user) {
            Auth::login($user);
            return redirect()->intended($user->role === 'dispatcher' ? '/dispatcher' : '/worker');
        }

        return back()->withErrors(['user_id' => 'Пользователь не найден']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}