<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInboxAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('inbox_ok')) {
            return redirect()->route('inbox.login');
        }

        return $next($request);
    }
}
