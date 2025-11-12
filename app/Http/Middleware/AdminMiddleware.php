<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek jika user sudah login DAN user adalah admin
        if (auth()->check() && auth()->user()->is_admin) {
            return $next($request);
        }
        // Jika tidak, tolak akses
        abort(403, 'UNAUTHORIZED ACTION.');
    }
}
