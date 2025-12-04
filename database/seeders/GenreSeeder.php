<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Action',
            'Comédie',
            'Drame',
            'Science-Fiction',
            'Horreur',
            'Aventure',
            'Romance',
            'Animation',
            'Thriller',
        ];

        foreach ($genres as $nom) {
            DB::table('t_genre_genre')->insert([
                'genre_nom' => $nom,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
