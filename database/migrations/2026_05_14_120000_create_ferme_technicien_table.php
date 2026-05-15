<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ferme_technicien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ferme_id')
                ->constrained('fermes')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['ferme_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ferme_technicien');
    }
};
