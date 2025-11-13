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
        Schema::create('perfil', function (Blueprint $table) {
            $table->id();
            $table->text('nome');
            $table->text('sobrenome');
            $table->float('telefone');
            $table->float('cpf');
            $table->enum('estado_civil', ['solteiro', 'casado', 'viuvo']);
            $table->string('email');
            $table->text('pais');
            $table->text('regiao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil');
    }
};
