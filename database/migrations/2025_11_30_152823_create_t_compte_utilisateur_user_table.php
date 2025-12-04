<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_compte_utilisateur_user', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('user_id');
            $table->string('user_pseudo', 100)->unique();
            $table->string('user_email', 191)->unique();
            $table->string('user_password_hash', 255);

            $table->enum('user_role', ['MEMBER', 'ADMIN'])->default('MEMBER');
            $table->dateTime('user_date_inscription')->nullable();
            $table->string('user_etat_compte', 50)->default('ACTIF');

            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_compte_utilisateur_user');
    }
};
