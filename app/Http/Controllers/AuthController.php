<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function showRegisterForm()
    {
        return view('register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt([
            'user_email'       => $credentials['email'],
            'password'         => $credentials['password'],
            'user_etat_compte' => 'Activé',
        ])) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    public function register(Request $request)
    {
        // Validation
        $data = $request->validate([
            'username' => 'required|string|max:100|unique:t_compte_utilisateur_user,user_pseudo',
            'email'    => 'required|email|max:191|unique:t_compte_utilisateur_user,user_email',
            'password' => 'required|string|min:6',
        ]);

        // Création de l’utilisateur
        $user = User::create([
            'user_pseudo'          => $data['username'],
            'user_email'           => $data['email'],
            'user_password_hash'   => Hash::make($data['password']),
            'user_role'            => 'MEMBER',     // par défaut
            'user_etat_compte'     => 'Activé',     // par défaut
            'user_date_inscription'=> now(),
        ]);

        // Connexion auto après inscription (optionnel mais pratique)
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/'); // retour à l’accueil
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
