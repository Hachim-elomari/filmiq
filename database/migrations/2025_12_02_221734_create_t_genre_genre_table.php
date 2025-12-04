<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_genre_genre', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('genre_id');
            $table->string('genre_nom', 100)->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_genre_genre');
    }
};
