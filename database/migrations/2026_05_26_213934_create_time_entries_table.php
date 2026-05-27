<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration responsável por criar a tabela de lançamentos de ponto.
 *
 * Cada registro representa uma jornada (entrada/saída) de um
 * colaborador em uma determinada data, com observação opcional.
 */
return new class extends Migration
{
    /**
     * Executa a migration, criando a tabela `time_entries`.
     */
    public function up(): void
    {
        Schema::create('time_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date');
            $table->time('clock_in');
            $table->time('clock_out')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'date']);
        });
    }

    /**
     * Reverte a migration, removendo a tabela `time_entries`.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_entries');
    }
};
