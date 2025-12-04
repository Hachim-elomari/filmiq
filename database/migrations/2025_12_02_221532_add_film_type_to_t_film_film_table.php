<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('t_film_film', function (Blueprint $table) {
            // enum FILM / SERIE, par défaut FILM
            $table->enum('film_type', ['FILM', 'SERIE'])
                  ->default('FILM')
                  ->after('film_titre');
        });
    }

    public function down(): void
    {
        Schema::table('t_film_film', function (Blueprint $table) {
            $table->dropColumn('film_type');
        });
    }
};
