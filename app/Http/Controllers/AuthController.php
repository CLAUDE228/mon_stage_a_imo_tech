<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role && $user->role->name === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('client.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ]);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'required|string|max:20',
            'role' => 'required|in:client,admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // hashé automatiquement
            'phone_number' => $request->phone_number,
            'role' => $request->role,
        ]);

        Auth::login($user);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('client.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }

    // Méthode de test pour diagnostiquer l'authentification
    public function testAuth()
    {
        $diagnostics = [
            'auth_check' => Auth::check(),
            'session_id' => session()->getId(),
            'session_data' => session()->all(),
            'user_agent' => request()->userAgent(),
            'ip_address' => request()->ip(),
        ];

        if (Auth::check()) {
            $user = Auth::user();
            $diagnostics['user_info'] = [
                'user_class' => get_class($user),
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'user_role_id' => $user->role_id,
                'user_role' => $user->role ? $user->role->name : 'Aucun rôle',
                'is_admin' => $user->role && $user->role->name === 'admin',
                'is_client' => $user->role && $user->role->name === 'client',
            ];
        } else {
            $diagnostics['user_info'] = 'Aucun utilisateur connecté';
        }

        dd($diagnostics);
    }
}