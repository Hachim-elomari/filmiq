<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CompteUtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('t_compte_utilisateur_user')->insert([
            [
                'user_pseudo' => 'admin',
                'user_email' => 'admin@filmiq.test',
                'user_password_hash' => Hash::make('admin123'),
                'user_role' => 'ADMIN',
                'user_date_inscription' => now(),
                'user_etat_compte' => 'Activé',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_pseudo' => 'user1',
                'user_email' => 'user1@filmiq.test',
                'user_password_hash' => Hash::make('user123'),
                'user_role' => 'MEMBER',
                'user_date_inscription' => now(),
                'user_etat_compte' => 'Activé',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_pseudo' => 'user2',
                'user_email' => 'user2@filmiq.test',
                'user_password_hash' => Hash::make('user123'),
                'user_role' => 'MEMBER',
                'user_date_inscription' => now(),
                'user_etat_compte' => 'Desactivé',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
