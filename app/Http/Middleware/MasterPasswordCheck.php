<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MasterPasswordCheck
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->get('master_password_authenticated') === true) {
            return $next($request);
        }

        return redirect()->route('login');
    }
}
