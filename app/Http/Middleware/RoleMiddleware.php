<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if(! $user || ! $user->is_active || ! $user->hasRole(...$roles)) {
            abort(403, 'YOU DONT HAVE ACCSESS IN HERE!');
        }

        return $next($request);
    }
}
