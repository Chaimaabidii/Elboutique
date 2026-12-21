<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AuthAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si l'utilisateur est authentifié et a un rôle admin
        if (Auth::check())
        {
            if(Auth::user()->utype === 'ADMIN')
            {
                return $next($request);
            }
            else{
                Session::flush();
                return redirect()->route('login');
            }
        }
        else{
            return redirect()->route('login')->with('error', "Vous n'avez pas accès à cette page.");
        }

        
    }
}
