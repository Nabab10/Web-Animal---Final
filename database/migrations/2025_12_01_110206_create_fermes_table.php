<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fermes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom');
            $table->string('numero_identification', 20)->unique();
            $table->string('ville')->nullable();
            $table->string('commune')->nullable();
            $table->string('image')->nullable();
            $table->string('departement')->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->boolean('statut')->default(1);
            $table->bigInteger('user_id');
            $table->bigInteger('gestionnaire_id')->nullable();
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
            $table->foreign('gestionnaire_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            $table->timestamps();
        });
    }

  
    public function down(): void
    {
        Schema::table('fermes', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};
