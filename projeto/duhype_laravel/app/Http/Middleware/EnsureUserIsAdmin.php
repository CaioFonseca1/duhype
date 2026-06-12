<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('usuario') || !data_get(session('usuario'), 'is_admin')) {
            return redirect()->route('home')->with('error', 'Acesso restrito aos administradores.');
        }

        return $next($request);
    }
}
