<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DriverMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->hasRole('driver'), 403, 'Halaman ini hanya untuk driver.');

        return $next($request);
    }
}
