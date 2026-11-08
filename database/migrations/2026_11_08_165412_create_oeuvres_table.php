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
            $table->string('titre');
            $table->enum('type', ['anime', 'manga']);
            $table->unsignedSmallInteger('annee');
            $table->enum('status', ['en_cours', 'termine', 'a_venir']);
            $table->unsignedSmallInteger('nb_episodes_tomes')->nullable();
            $table->string('studio');
            $table->string('image')->nullable();
            $table->text('synopsis');
            $table->decimal('note', 3, 2)->default(0);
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
