<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_avis_avis', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('avis_id');

            $table->tinyInteger('avis_note'); // 1..5 par exemple
            $table->text('avis_commentaire')->nullable();
            $table->dateTime('avis_date_creation')->nullable();
            $table->boolean('avis_est_supprime')->default(false);

            // FK vers utilisateur
            $table->unsignedBigInteger('user_id');
            // FK vers film
            $table->unsignedBigInteger('film_id');

            $table->timestamps();

            // Clés étrangères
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
        Schema::table('t_avis_avis', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['film_id']);
        });

        Schema::dropIfExists('t_avis_avis');
    }
};
