<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_film_film', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('film_id');
            $table->string('film_titre', 255);
            $table->text('film_synopsis')->nullable();
            $table->date('film_date_sortie')->nullable();
            $table->integer('film_duree_minutes')->nullable();

            $table->enum('film_statut_sortie', ['EN_SALLE', 'A_VENIR', 'STREAMING', 'AUTRE'])
                  ->default('EN_SALLE');

            $table->string('film_affiche_url', 255)->nullable();
            $table->string('film_bande_annonce_url', 255)->nullable();

            $table->decimal('film_note_moyenne', 3, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_film_film');
    }
};
