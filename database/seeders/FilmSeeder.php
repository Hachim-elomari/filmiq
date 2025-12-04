<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('t_film_film')->insert([
            [
                'film_titre' => 'The Hangover',
                'film_type'  => 'FILM',
                'film_synopsis' => 'Un groupe d’amis se réveille à Las Vegas après une nuit folle...',
                'film_date_sortie' => '2009-06-05',
                'film_duree_minutes' => 100,
                'film_statut_sortie' => 'AUTRE',
                'film_affiche_url' => 'assets/img/the-hangover.jpg',
                'film_bande_annonce_url' => null,
                'film_note_moyenne' => 7.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'film_titre' => 'John Wick',
                'film_type'  => 'FILM',
                'film_synopsis' => 'Un ancien tueur à gages reprend du service...',
                'film_date_sortie' => '2014-10-24',
                'film_duree_minutes' => 101,
                'film_statut_sortie' => 'AUTRE',
                'film_affiche_url' => 'assets/img/john-wick.jpg',
                'film_bande_annonce_url' => null,
                'film_note_moyenne' => 8.2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'film_titre' => 'Scream',
                'film_type'  => 'FILM',
                'film_synopsis' => 'Un tueur masqué terrorise une petite ville...',
                'film_date_sortie' => '1996-12-20',
                'film_duree_minutes' => 111,
                'film_statut_sortie' => 'AUTRE',
                'film_affiche_url' => 'assets/img/scream-ghostface.jpg',
                'film_bande_annonce_url' => null,
                'film_note_moyenne' => 9.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'film_titre' => 'Mr Robot',
                'film_type'  => 'SERIE',
                'film_synopsis' => 'Un jeune hacker souffrant de troubles sociaux...',
                'film_date_sortie' => '2015-06-24',
                'film_duree_minutes' => null,
                'film_statut_sortie' => 'AUTRE',
                'film_affiche_url' => 'assets/img/mr-robot.jpg',
                'film_bande_annonce_url' => null,
                'film_note_moyenne' => 7.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'film_titre' => 'Dark',
                'film_type'  => 'SERIE',
                'film_synopsis' => 'Mystères et voyage temporel dans une petite ville allemande.',
                'film_date_sortie' => '2017-12-01',
                'film_duree_minutes' => null,
                'film_statut_sortie' => 'AUTRE',
                'film_affiche_url' => 'assets/img/dark.jpg',
                'film_bande_annonce_url' => null,
                'film_note_moyenne' => 8.2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'film_titre' => 'The Boys',
                'film_type'  => 'SERIE',
                'film_synopsis' => 'Des justiciers affrontent des super-héros corrompus.',
                'film_date_sortie' => '2019-07-26',
                'film_duree_minutes' => null,
                'film_statut_sortie' => 'AUTRE',
                'film_affiche_url' => 'assets/img/the-boys.jpg',
                'film_bande_annonce_url' => null,
                'film_note_moyenne' => 9.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
