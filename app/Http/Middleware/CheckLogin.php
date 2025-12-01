<?php

namespace App\Http\Middleware;
use App\Http\Controllers\courseComtroller;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next): Response
    {
     if (!session()->has('login_status') || session('login_status') !== 'run') {
            return redirect('/login')->with('message', 'Please log in first.');
        }
        

        return $next($request);
    }
}

