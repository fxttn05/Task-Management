<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HakAkses
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    if (in_array(auth()->user()->is_admin, $roles, true)) {
        return $next($request);
    }
    if (auth()->user()->is_admin === 'ya') {
        return redirect('/admin');
    }
    
    return redirect('/');

    abort(403); // forbidden
}
}
