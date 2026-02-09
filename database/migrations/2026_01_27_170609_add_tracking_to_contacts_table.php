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
        Schema::create('agences', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('url_site')->nullable();
            $table->string('email')->nullable();
            // Le coeur de ton suivi :
            $table->string('statut')->default('A contacter'); // A contacter, Contacté, Relancé, Réponse, Refusé
            $table->text('notes')->nullable();
            $table->timestamp('derniere_relance_le')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agences');
    }
};
