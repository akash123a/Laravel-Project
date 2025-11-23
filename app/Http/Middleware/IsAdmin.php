<?php

namespace App\Http\Middleware;

app/Http/Middleware/IsAdmin.php;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
 public function handle($request, Closure $next)
{
    if (auth()->user()->role != 'admin') {
        return redirect('/'); // not allowed
    }

    return $next($request);
}

}
