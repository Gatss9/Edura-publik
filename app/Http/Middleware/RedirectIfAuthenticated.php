<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        if (Auth::check()) {
            switch (Auth::user()->role) {
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'tutor':
                    return redirect()->route('dashboard.tutor');
                case 'validator':
                    return redirect()->route('validator.dashboard');
                case 'murid':
                default:
                    return redirect()->route('dashboard.murid');
            }
        }

        return $next($request);
    }
}