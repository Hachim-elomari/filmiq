<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilmGenreSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les IDs des genres
        $genres = DB::table('t_genre_genre')->pluck('genre_id', 'genre_nom');

        // Récupérer les IDs des films
        $films = DB::table('t_film_film')->pluck('film_id', 'film_titre');

        $data = [
            // FILMS
            ['film' => 'The Hangover', 'genre' => 'Comédie'],
            ['film' => 'John Wick',    'genre' => 'Action'],
            ['film' => 'Scream',       'genre' => 'Horreur'],
            ['film' => 'Scream',       'genre' => 'Thriller'],

            // SERIES
            ['film' => 'Mr Robot',     'genre' => 'Thriller'],
            ['film' => 'Mr Robot',     'genre' => 'Drame'],
            ['film' => 'Dark',         'genre' => 'Science-Fiction'],
            ['film' => 'Dark',         'genre' => 'Thriller'],
            ['film' => 'The Boys',     'genre' => 'Action'],
            ['film' => 'The Boys',     'genre' => 'Science-Fiction'],
        ];

        foreach ($data as $item) {
            $filmId  = $films[$item['film']] ?? null;
            $genreId = $genres[$item['genre']] ?? null;

            if ($filmId && $genreId) {
                DB::table('t_film_genre')->insert([
                    'film_id' => $filmId,
                    'genre_id' => $genreId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
