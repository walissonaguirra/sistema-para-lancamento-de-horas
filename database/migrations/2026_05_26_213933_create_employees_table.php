<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration responsável por criar a tabela de colaboradores.
 *
 * Cada colaborador é uma pessoa física vinculada à empresa para
 * fins de controle de jornada e geração de relatórios de horas.
 */
return new class extends Migration
{
    /**
     * Executa a migration, criando a tabela `employees`.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('document', 14)->nullable()->unique();
            $table->string('position')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverte a migration, removendo a tabela `employees`.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
