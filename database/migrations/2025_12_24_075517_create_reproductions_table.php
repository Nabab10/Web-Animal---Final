<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reproductions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('boeuf_id');
            $table->string('type');
            $table->date('date_reproduction');
            $table->timestamps();

            $table->foreign('boeuf_id')
                ->references('id')
                ->on('boeufs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reproductions');
    }
};

