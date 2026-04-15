<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicos', function (Blueprint $table) {
            $table->id('id_medico');
            $table->unsignedBigInteger('id_usuario');
            $table->string('cpf', 14)->unique();
            $table->string('crm', 20)->unique();
            $table->string('nome');
            $table->string('telefone', 20);
            $table->string('endereco');

            $table->foreign('id_usuario')
                  ->references('id_usuario')
                  ->on('usuarios')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
