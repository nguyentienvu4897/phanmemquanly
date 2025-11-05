<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;

use Closure;

class UserLogIn
{

    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->status == 1) {
            return $next($request);
        }
        else {
            Auth::logout();
            return redirect()->route('login');
        }
    }
}
