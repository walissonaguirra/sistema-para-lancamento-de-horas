<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Popula a tabela `users` com um usuário administrador padrão.
 *
 * Use as credenciais abaixo para acessar o sistema em ambiente
 * de desenvolvimento.
 */
class UserSeeder extends Seeder
{
    /**
     * Cria o usuário padrão.
     *
     * Credenciais:
     *  - E-mail:  admin@empresa.com.br
     *  - Senha:   password
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@empresa.com.br'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );
    }
}
