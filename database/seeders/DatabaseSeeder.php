<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            //CompteUtilisateurSeeder::class,
            GenreSeeder::class,
            FilmSeeder::class,
            FilmGenreSeeder::class,
        ]);
    }
}
