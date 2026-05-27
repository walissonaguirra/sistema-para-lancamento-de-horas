<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

/**
 * Popula a tabela `employees` com colaboradores fictícios.
 *
 * Os nomes, cargos e documentos seguem o contexto brasileiro
 * para facilitar a apresentação e os testes manuais.
 */
class EmployeeSeeder extends Seeder
{
    /**
     * Cria a lista padrão de colaboradores.
     */
    public function run(): void
    {
        $employees = [
            ['name' => 'Ana Beatriz Souza',     'email' => 'ana.souza@empresa.com.br',     'document' => '123.456.789-01', 'position' => 'Desenvolvedora Full Stack',  'active' => true],
            ['name' => 'Bruno Carvalho Lima',   'email' => 'bruno.lima@empresa.com.br',    'document' => '234.567.890-12', 'position' => 'Analista de Dados',          'active' => true],
            ['name' => 'Carla Mendes Ribeiro',  'email' => 'carla.ribeiro@empresa.com.br', 'document' => '345.678.901-23', 'position' => 'Designer UI/UX',             'active' => true],
            ['name' => 'Diego Almeida Pereira', 'email' => 'diego.pereira@empresa.com.br', 'document' => '456.789.012-34', 'position' => 'Gerente de Projetos',        'active' => true],
            ['name' => 'Eduarda Nascimento',    'email' => 'eduarda.n@empresa.com.br',     'document' => '567.890.123-45', 'position' => 'Analista de Marketing',      'active' => true],
            ['name' => 'Felipe Oliveira Cruz',  'email' => 'felipe.cruz@empresa.com.br',   'document' => '678.901.234-56', 'position' => 'Desenvolvedor Back-end',     'active' => true],
            ['name' => 'Gabriela Pinto Rocha',  'email' => 'gabriela.r@empresa.com.br',    'document' => '789.012.345-67', 'position' => 'QA Engineer',                'active' => true],
            ['name' => 'Henrique Costa Vieira', 'email' => 'henrique.v@empresa.com.br',    'document' => '890.123.456-78', 'position' => 'DevOps',                     'active' => true],
            ['name' => 'Isabela Freitas',       'email' => 'isabela.f@empresa.com.br',     'document' => '901.234.567-89', 'position' => 'Analista Financeiro',        'active' => true],
            ['name' => 'João Pedro Martins',    'email' => 'joao.martins@empresa.com.br',  'document' => '012.345.678-90', 'position' => 'Recursos Humanos',           'active' => false],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['email' => $employee['email']],
                $employee,
            );
        }
    }
}
