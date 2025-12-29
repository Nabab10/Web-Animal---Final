<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('poids_animals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('bovin_id');
            $table->string('categorie_age');
            $table->decimal('valeur_poids', 8, 2);
            $table->date('date_mesure');
            $table->timestamps();

            $table->foreign('bovin_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poids_animals');
    }
};

