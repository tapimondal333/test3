<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
   public function handle(Request $request, Closure $next)
    {
        // make sure user is authenticated first
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // check the actual column in your users table (you have 'usertype')
        if (strtolower((string) (Auth::user()->usertype ?? '')) !== 'admin') {
            // non-admin -> send to home
            return redirect()->route('home');
        }

        return $next($request);
    }
}