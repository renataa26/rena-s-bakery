<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->hasRole('customer'), 403, 'Pemesanan hanya tersedia untuk akun pelanggan.');

        return $next($request);
    }
}
