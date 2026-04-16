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
        Schema::create('cadastro_produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email');
            $table->decimal('quantidade',65);
            $table->decimal('valor', 100);  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadastro_produtos');
    }
};
