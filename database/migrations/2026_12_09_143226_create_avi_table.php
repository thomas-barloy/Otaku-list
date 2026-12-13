<?php

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avis', function (Blueprint $table) {
            $table->foreignIdFor(Oeuvre::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('contenu');
            $table->unsignedTinyInteger('note'); // de 1 à 5
            $table->timestamps(); // created_at = date de publication
            $table->primary(['oeuvre_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
