<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUser
{
    public function handle(Request $request, Closure $next): Response
    {
        // Add your user check logic here
        if (Auth::check()) {
            return redirect()->route('login')
        ->with('error', 'Please login first');
}
        return $next($request);
    }


        
}