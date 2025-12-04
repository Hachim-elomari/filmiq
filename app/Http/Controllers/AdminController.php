<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Avis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Tableau de bord admin :
     * - liste des utilisateurs
     * - derniers avis
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        $avis = DB::table('t_avis_avis')
            ->join('t_compte_utilisateur_user', 't_avis_avis.user_id', '=', 't_compte_utilisateur_user.user_id')
            ->join('t_film_film', 't_avis_avis.film_id', '=', 't_film_film.film_id')
            ->where('t_avis_avis.avis_est_supprime', 0)
            ->orderBy('t_avis_avis.avis_date_creation', 'desc')
            ->limit(10)
            ->select(
                't_avis_avis.*',
                't_compte_utilisateur_user.user_pseudo',
                't_compte_utilisateur_user.user_etat_compte',
                't_film_film.film_titre'
            )
            ->get();

        return view('admin.dashboard', compact('users', 'avis'));
    }

    /**
     * Activer / désactiver un compte utilisateur.
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);

        // Empêcher de se désactiver soi-même (optionnel mais logique)
        if ($user->user_id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        // Ici tu utilises "Activé" / "Desactivé" comme valeurs en BDD
        $user->user_etat_compte = $user->user_etat_compte === 'Activé' ? 'Desactivé' : 'Activé';
        $user->save();

        return back()->with('success', 'Statut du compte mis à jour.');
    }

    /**
     * Promouvoir / rétrograder un utilisateur (MEMBER <-> ADMIN).
     */
    public function toggleUserRole($id)
    {
        $user = User::findOrFail($id);

        // Optionnel : empêcher de retirer le dernier ADMIN
        if ($user->user_role === 'ADMIN') {
            $adminCount = User::where('user_role', 'ADMIN')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Impossible de rétrograder le dernier administrateur.');
            }
        }

        $user->user_role = $user->user_role === 'ADMIN' ? 'MEMBER' : 'ADMIN';
        $user->save();

        return back()->with('success', 'Rôle utilisateur mis à jour.');
    }

    /**
     * Suppression totale du compte :
     * - le compte
     * - ses avis
     * - sa watchlist
     * grâce aux ON DELETE CASCADE.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->user_id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return back()->with('success', 'Compte supprimé définitivement.');
    }

    /**
     * Suppression d’un avis (logique : on marque avis_est_supprime = 1).
     */
    public function deleteAvis($id)
    {
        $avis = Avis::findOrFail($id);
        $avis->avis_est_supprime = 1;
        $avis->save();

        return back()->with('success', 'Avis supprimé.');
    }
}
