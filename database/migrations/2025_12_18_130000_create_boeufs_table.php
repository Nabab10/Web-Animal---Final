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
        Schema::create('boeufs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ferme_id'); 
            $table->string('nom');
            $table->string('sexe');
            $table->string('numero_identification', 20)->unique();
            $table->string('date_naissance');
            $table->string('date_fin_vie');
            $table->string('date_debut_vie');
            $table->timestamps();

            $table->index('ferme_id');
            $table->foreign('ferme_id')
                ->references('id')
                ->on('fermes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boeufs');
    }
};




