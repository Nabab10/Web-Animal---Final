<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bovin_id')->constrained('bovins')->onDelete('cascade'); // lien avec la table des animaux

            $table->string('categorie_age')->nullable();; // naissance, sevrage, 1an, adulte
            $table->float('valeur_poids')->nullable(); // poids de l'animal
            $table->float('score')->nullable(); // NEC (1 à 5)
            
            // Production laitière
            $table->float('quantite_lait')->nullable(); // litres
            $table->string('qualite_lait')->nullable(); // ex: "test1 OK", ou "bon", etc.
            
            // Reproduction
            $table->string('type_reproduction')->nullable(); // saillie / IA
            $table->string('etat_gestation')->nullable(); // enceinte, non enceinte
            $table->date('date_velage')->nullable(); // date de vêlage
            $table->string('type_velage')->nullable(); // simple, gémellaire, multiple
            $table->integer('nombre_petits')->nullable(); // calculé automatiquement
            $table->date('date_jour')->nullable(); // date de l'enregistrement

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performances');
    }
};

