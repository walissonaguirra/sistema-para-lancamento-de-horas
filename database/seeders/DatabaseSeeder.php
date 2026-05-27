<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder principal da aplicação.
 *
 * Orquestra a execução dos seeders específicos de usuários,
 * colaboradores e lançamentos de ponto, nessa ordem para
 * respeitar as dependências de chave estrangeira.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Executa os seeders na ordem correta.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            EmployeeSeeder::class,
            TimeEntrySeeder::class,
        ]);
    }
}
