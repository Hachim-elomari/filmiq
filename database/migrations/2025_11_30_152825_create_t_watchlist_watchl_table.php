<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_watchlist_watchl', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('watchl_id');

            $table->dateTime('watchl_date_ajout')->nullable();

            // FKs
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('film_id');

            $table->timestamps();

            // Un même film ne peut être présent qu'une seule fois
            // dans la watchlist d'un utilisateur
            $table->unique(['user_id', 'film_id']);

            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('t_compte_utilisateur_user')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('film_id')
                  ->references('film_id')
                  ->on('t_film_film')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('t_watchlist_watchl', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['film_id']);
            $table->dropUnique(['user_id', 'film_id']);
        });

        Schema::dropIfExists('t_watchlist_watchl');
    }
};
