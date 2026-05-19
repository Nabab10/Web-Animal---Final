<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bovin_morphologies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bovin_id')->constrained('bovins')->onDelete('cascade');
            $table->string('couleur_robe')->nullable();
            $table->string('motif_robe')->nullable();
            $table->string('couleur_peau')->nullable();
            $table->float('taille_cm')->nullable();
            $table->float('longueur_cm')->nullable();
            $table->enum('presence_cornes', ['present', 'absent'])->nullable();
            $table->float('taille_cornes_cm')->nullable();
            $table->string('forme_cornes')->nullable();
            $table->enum('presence_bosse', ['present', 'absent'])->nullable();
            $table->string('taille_bosse')->nullable();
            $table->string('forme_oreilles')->nullable();
            $table->string('etat_general')->nullable();
            $table->string('score_corporel')->nullable();
            $table->text('particularites')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bovin_morphologies');
    }
};
