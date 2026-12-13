<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oeuvre_id')
                ->constrained('oeuvres')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->unsignedInteger('numero');
            $table->string('titre');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duree_minutes')->nullable();
            $table->date('date_diffusion')->nullable();
            $table->timestamps();

            $table->unique(['oeuvre_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('episodes');
    }
};
