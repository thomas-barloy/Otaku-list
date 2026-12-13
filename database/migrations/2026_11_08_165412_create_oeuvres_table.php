<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('oeuvres', function (Blueprint $table) {
            $table->id();
            $table->string('titre_original')->nullable();
            $table->string('titre_francais')->nullable();
            $table->string('type')->nullable();
            $table->string('genre')->nullable();
            $table->string('auteur')->nullable();
            $table->unsignedSmallInteger('annee_parution')->nullable();
            $table->string('statut')->nullable();
            $table->string('studio_animation')->nullable();
            $table->unsignedSmallInteger('nombre_tomes')->nullable();
            $table->unsignedSmallInteger('nombre_episodes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oeuvres');
    }
};
