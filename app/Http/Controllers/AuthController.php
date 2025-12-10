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
        // Validation basique des champs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // On cherche l'utilisateur par son email
        $user = \App\Models\User::where('user_email', $credentials['email'])->first();

        // 1) Si aucun utilisateur trouvé -> message générique
        if (!$user) {
            return back()
                ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
                ->withInput();
        }

        // 2) Si le compte est désactivé -> message spécifique
        if ($user->user_etat_compte === 'Desactivé') {
            return back()
                ->withErrors(['email' => 'Vous ne pouvez pas vous connecter, votre compte est désactivé.'])
                ->withInput();
        }

        // 3) Tentative d'authentification (mot de passe)
        //    On ne filtre plus sur user_etat_compte ici, on l'a déjà vérifié au-dessus
        if (
            !\Illuminate\Support\Facades\Auth::attempt([
                'user_email' => $credentials['email'],
                'password' => $credentials['password'],
            ])
        ) {
            return back()
                ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
                ->withInput();
        }

        // 4) Connexion OK
        $request->session()->regenerate();

        return redirect()->route('home');
    }



    public function register(Request $request)
    {
        // Validation
        $data = $request->validate([
            'username' => 'required|string|max:100|unique:t_compte_utilisateur_user,user_pseudo',
            'email' => 'required|email|max:191|unique:t_compte_utilisateur_user,user_email',
            'password' => 'required|string|min:6',
        ]);

        // Création de l’utilisateur
        $user = User::create([
            'user_pseudo' => $data['username'],
            'user_email' => $data['email'],
            'user_password_hash' => Hash::make($data['password']),
            'user_role' => 'MEMBER',     // par défaut
            'user_etat_compte' => 'Activé',     // par défaut
            'user_date_inscription' => now(),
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

    /**
     * Affichage du profil de l'utilisateur
     * Ce dernier peut modifier son pseudo ou mot de passe
     */
    public function showProfile()
{
    $user = Auth::user(); // utilisateur connecté
    return view('profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = Auth::user();

    // 1) Validation
    $data = $request->validate([
        'pseudo'             => 'required|string|max:100|unique:t_compte_utilisateur_user,user_pseudo,' . $user->user_id . ',user_id',
        'current_password'   => 'nullable|required_with:new_password|string',
        'new_password'       => 'nullable|min:8|confirmed', // attend aussi new_password_confirmation
    ]);

    // 2) Mise à jour du pseudo (toujours possible)
    $user->user_pseudo = $data['pseudo'];

    // 3) Si l'utilisateur veut changer de mot de passe
    if (!empty($data['new_password'])) {

        // Vérifier le mot de passe actuel
        if (!Hash::check($data['current_password'], $user->user_password_hash)) {
            return back()
                ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                ->withInput();
        }

        // Enregistrer le nouveau mot de passe hashé
        $user->user_password_hash = Hash::make($data['new_password']);
    }

    $user->save();

    return back()->with('success', 'Votre profil a été mis à jour.');
}

}
