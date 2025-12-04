<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer paramètres GET : ?genre=ID & ?q=texte
        $genreId = $request->query('genre');
        $search  = $request->query('q');

        // Tous les genres pour la sidebar
        $genres = Genre::orderBy('genre_nom')->get();

        // Base des requêtes
        $filmsQuery  = Film::where('film_type', 'FILM')->with('genres');
        $seriesQuery = Film::where('film_type', 'SERIE')->with('genres');

        // Filtre recherche par titre (films + séries)
        if ($search) {
            $filmsQuery->where('film_titre', 'like', '%' . $search . '%');
            $seriesQuery->where('film_titre', 'like', '%' . $search . '%');
        }

        // Filtre par genre (via relation many-to-many)
        if ($genreId) {
            $filmsQuery->whereHas('genres', function ($q) use ($genreId) {
                $q->where('t_genre_genre.genre_id', $genreId);
            });

            $seriesQuery->whereHas('genres', function ($q) use ($genreId) {
                $q->where('t_genre_genre.genre_id', $genreId);
            });
        }

        $films  = $filmsQuery->get();
        $series = $seriesQuery->get();

        return view('index', [
            'films'   => $films,
            'series'  => $series,
            'genres'  => $genres,
            'genreId' => $genreId,
            'search'  => $search,
        ]);
    }
}
