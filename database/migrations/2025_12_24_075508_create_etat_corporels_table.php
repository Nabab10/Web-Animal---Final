<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('etat_corporels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('bovin_id');
            $table->integer('score');
            $table->date('date_observation');
            $table->timestamps();

            $table->foreign('bovin_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etat_corporels');
    }
};

