<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class banned
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        $user = $request->user();
        if ($user && $user->status === 'banned') {
            return redirect()->route('logoutBanned')->with('error', 'Your account has been banned. Please contact support for more information.');
        }
        return $next($request);
    }
}
