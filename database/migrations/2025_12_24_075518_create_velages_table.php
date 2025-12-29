<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('velages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('bovin_id');
            $table->date('date_velage');
            $table->string('type_velage');
            $table->timestamps();

            $table->foreign('bovin_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('velages');
    }
};

