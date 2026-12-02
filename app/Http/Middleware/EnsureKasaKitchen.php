<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKasaKitchen
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->guest(route('kasa.login'));
        }

        if (! $request->user()->isKitchen()) {
            return redirect()->route('kasa.home');
        }

        return $next($request);
    }
}
