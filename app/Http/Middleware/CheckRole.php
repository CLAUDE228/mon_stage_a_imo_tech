<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = Auth::user();

        // Vérifier si l'utilisateur a un rôle
        if (!$user->role) {
            Auth::logout();
            return redirect('/login')->with('error', 'Votre compte n\'a pas de rôle attribué. Veuillez contacter l\'administrateur.');
        }

        // Vérifier les permissions selon le rôle
        if ($role === 'admin' && $user->role !== 'admin') {
            return redirect('/')->with('error', 'Accès refusé. Vous devez être administrateur.');
        }

        if ($role === 'client' && $user->role !== 'client') {
            return redirect('/')->with('error', 'Accès refusé. Vous devez être client.');
        }

        return $next($request);
    }
}
