<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Avis;
use App\Models\Genre;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FilmController extends Controller
{
    public function show($id)
    {
        $film = Film::findOrFail($id);

        // Genres DU FILM (pour afficher "Comédie • Action" sous le titre)
        $filmGenres = DB::table('t_genre_genre')
            ->join('t_film_genre', 't_genre_genre.genre_id', '=', 't_film_genre.genre_id')
            ->where('t_film_genre.film_id', $film->film_id)
            ->pluck('genre_nom')           // Collection de noms
            ->toArray();                   // -> array pour implode

        // Tous les genres (pour la sidebar)
        $genresSidebar = Genre::orderBy('genre_nom')->get();

        // Avis
        $avis = DB::table('t_avis_avis')
            ->join('t_compte_utilisateur_user', 't_avis_avis.user_id', '=', 't_compte_utilisateur_user.user_id')
            ->where('t_avis_avis.film_id', $film->film_id)
            ->where('t_avis_avis.avis_est_supprime', 0)
            ->orderBy('t_avis_avis.avis_date_creation', 'desc')
            ->select('t_avis_avis.*', 't_compte_utilisateur_user.user_pseudo')
            ->get();

        $avgNote = $avis->avg('avis_note');
        $countAvis = $avis->count();

        return view('movie', [
            'film' => $film,
            'filmGenres' => $filmGenres,    // <- pour le header
            'genresSidebar' => $genresSidebar, // <- pour la barre gauche
            'avis' => $avis,
            'avgNote' => $avgNote,
            'countAvis' => $countAvis,
        ]);
    }


    public function addAvis($id, Request $request)
    {
        $film = Film::findOrFail($id);

        $data = $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:2000',
        ]);

        Avis::create([
            'avis_note' => $data['note'],
            'avis_commentaire' => $data['commentaire'],
            'avis_date_creation' => now(),
            'avis_est_supprime' => 0,
            'user_id' => Auth::id(),     // user connecté
            'film_id' => $film->film_id,
        ]);

        return redirect()
            ->route('films.show', $film->film_id)
            ->with('success', 'Votre avis a été enregistré.');
    }

    public function updateAvis($id, Request $request)
    {
        // On récupère l'avis
        $avis = Avis::findOrFail($id);

        // Vérifier que l'utilisateur connecté est bien l'auteur
        if ($avis->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez modifier que vos propres avis.');
        }

        $data = $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:2000',
        ]);

        $avis->avis_note = $data['note'];
        $avis->avis_commentaire = $data['commentaire'];
        $avis->avis_date_creation = now(); // tu peux aussi garder l’ancienne date si tu préfères
        $avis->save();

        return redirect()
            ->route('films.show', $avis->film_id)
            ->with('success', 'Votre avis a été modifié.');
    }

    public function deleteAvis($id)
    {
        $avis = Avis::findOrFail($id);

        // Vérifier que l'utilisateur connecté est bien l'auteur
        if ($avis->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez supprimer que vos propres avis.');
        }

        // Logique douce : on marque comme supprimé
        $avis->avis_est_supprime = 1;
        $avis->save();

        return redirect()
            ->route('films.show', $avis->film_id)
            ->with('success', 'Votre avis a été supprimé.');
    }

}
