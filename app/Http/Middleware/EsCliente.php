<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EsCliente
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user() || ! $request->user()->esCliente()) {
            return redirect()->route('panel');
        }

        return $next($request);
    }
}
