<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        $masterPassword = config('app.master_admin_password');

        if ($request->input('password') === $masterPassword) {
            $request->session()->put('master_password_authenticated', true);
            $request->session()->regenerate();

            return Inertia::location(route('room.index'));
        }

        return Inertia::render('AdminLogin', [
            'errors' => 'Falsches Passwort, bitte erneut versuchen.',
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('master_password_authenticated');
        $request->session()->regenerate();

        return redirect()->route('login');
    }
}
