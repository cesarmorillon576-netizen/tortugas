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
        Schema::create('tortugas', function(Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->string('color_antifaz');
            $table->integer('edad');
            $table->foreignId('arma_id')->nullable();
            $table->foreign('arma_id')->references('id')->on('armas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tortugas');
    }
};
