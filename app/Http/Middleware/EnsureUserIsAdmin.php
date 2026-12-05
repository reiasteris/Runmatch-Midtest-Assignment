<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Runs after the "auth" middleware, so a user always exists here.
        abort_unless($request->user()?->isAdmin(), 403, 'Administrators only.');

        return $next($request);
    }
}
