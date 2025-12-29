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
        Schema::create('bovins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ferme_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('nom')->nullable();
            $table->string('sexe');
            $table->string('race');
            $table->integer('age');
            $table->string('numero_identification', 20)->unique();
            $table->date('date_naissance')->nullable();

            $table->foreign('parent_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('set null');

            $table->foreign('ferme_id')
                ->references('id')
                ->on('fermes')
                ->onDelete('cascade');

            $table->timestamps();
        });
    } // ✅ ACCOLADE MANQUANTE

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bovins');
    }
};
