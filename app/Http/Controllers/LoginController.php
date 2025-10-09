<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        $request->validated();

        $request->session()->put('master_password_authenticated', true);
        $request->session()->regenerate();

        return Inertia::location(route('room.index'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('master_password_authenticated');
        $request->session()->regenerate();

        return redirect()->route('login');
    }
}
