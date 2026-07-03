<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EsStaff
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user() || ! $request->user()->esStaff()) {
            return redirect()->route('clientes-portal.panel');
        }

        return $next($request);
    }
}
