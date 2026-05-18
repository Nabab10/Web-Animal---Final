<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bovins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ferme_id');
              $table->unsignedBigInteger('provenance_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('race_id')->nullable();
            $table->string('nom')->nullable();
            $table->string('sexe');
            $table->string('numero_identification', 20)->unique();
            $table->date('date_naissance')->nullable();
            
            $table->foreign('parent_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('set null');
                
            $table->foreign('provenance_id')
                ->references('id')
                ->on('provenances')
                ->onDelete('set null');
                
            $table->foreign('ferme_id')
                ->references('id')
                ->on('fermes')
                ->onDelete('cascade');
            $table->foreign('race_id')
                ->references('id')
                ->on('races')
                ->onDelete('set null');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('bovins');
    }
};
