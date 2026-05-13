<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bovin_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bovin_id')->constrained('bovins')->onDelete('cascade');
            $table->string('chemin');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
    
            $table->index('bovin_id');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('bovin_images');
    }
};
