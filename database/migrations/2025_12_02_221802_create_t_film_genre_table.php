<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_film_genre', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->unsignedBigInteger('film_id');
            $table->unsignedBigInteger('genre_id');

            // PK composite
            $table->primary(['film_id', 'genre_id']);

            $table->timestamps();

            // FK vers film
            $table->foreign('film_id')
                  ->references('film_id')
                  ->on('t_film_film')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            // FK vers genre
            $table->foreign('genre_id')
                  ->references('genre_id')
                  ->on('t_genre_genre')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('t_film_genre', function (Blueprint $table) {
            $table->dropForeign(['film_id']);
            $table->dropForeign(['genre_id']);
        });

        Schema::dropIfExists('t_film_genre');
    }
};
