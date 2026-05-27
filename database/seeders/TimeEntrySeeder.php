<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\TimeEntry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Popula a tabela `time_entries` com lançamentos fictícios.
 *
 * Para cada colaborador ativo é gerada uma jornada útil dos
 * últimos 20 dias úteis, alternando levemente os horários de
 * entrada e saída e adicionando observações em alguns dias.
 */
class TimeEntrySeeder extends Seeder
{
    /**
     * Gera os lançamentos de exemplo.
     */
    public function run(): void
    {
        $activeEmployees = Employee::where('active', true)->get();

        $notes = [
            null,
            null,
            null,
            'Atendimento ao cliente prolongado.',
            'Reunião extra com o time de produto.',
            'Home office.',
            'Atrasado por motivo de trânsito.',
        ];

        foreach ($activeEmployees as $employee) {
            $date = Carbon::now()->startOfDay();
            $created = 0;

            while ($created < 20) {
                if (! $date->isWeekend()) {
                    $clockInHour = rand(7, 9);
                    $clockInMin = [0, 5, 10, 15, 30][array_rand([0, 5, 10, 15, 30])];

                    $clockIn = sprintf('%02d:%02d:00', $clockInHour, $clockInMin);
                    $clockOutHour = $clockInHour + 8 + rand(0, 1);
                    $clockOut = sprintf('%02d:%02d:00', min($clockOutHour, 23), $clockInMin);

                    TimeEntry::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'clock_in' => $clockIn,
                        'clock_out' => $clockOut,
                        'notes' => $notes[array_rand($notes)],
                    ]);

                    $created++;
                }

                $date->subDay();
            }
        }
    }
}
