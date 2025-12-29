<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_laits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('bovin_id');
            $table->decimal('quantite_lait', 8, 2);
            $table->date('date_collecte');
            $table->timestamps();

            $table->foreign('bovin_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_laits');
    }
};

