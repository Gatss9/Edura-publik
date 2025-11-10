<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user->role === 'tutor') {
            return redirect()->route('dashboard.tutor');
        }

        return redirect()->route('dashboard.murid');
    }
}