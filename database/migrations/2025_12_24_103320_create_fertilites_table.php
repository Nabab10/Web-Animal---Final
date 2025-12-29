<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fertilites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bovin_id');
            $table->string('intervention')->default('Vêlage');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('intervalle'); 
            $table->timestamps();

            $table->foreign('bovin_id')->references('id')->on('bovins')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fertilites');
    }
};

