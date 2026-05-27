<?php

namespace App\Models;

use Database\Factories\TimeEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa um lançamento de ponto de um colaborador.
 *
 * Cada lançamento possui data, hora de entrada, hora de saída
 * (opcional, caso o colaborador ainda esteja em jornada) e
 * uma observação textual livre.
 */
#[Fillable(['employee_id', 'date', 'clock_in', 'clock_out', 'notes'])]
class TimeEntry extends Model
{
    /** @use HasFactory<TimeEntryFactory> */
    use HasFactory;

    /**
     * Conversões de atributos para tipos PHP nativos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Relação com o colaborador dono do lançamento.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Calcula o total de horas trabalhadas no lançamento.
     *
     * Retorna `null` quando não houver hora de saída registrada.
     * Caso a saída seja anterior à entrada, considera virada de
     * dia (adiciona 24 horas ao horário de saída).
     */
    public function getWorkedHoursAttribute(): ?float
    {
        if (! $this->clock_out) {
            return null;
        }

        $clockIn = strtotime($this->date->format('Y-m-d').' '.$this->clock_in);
        $clockOut = strtotime($this->date->format('Y-m-d').' '.$this->clock_out);

        if ($clockOut < $clockIn) {
            $clockOut += 86400;
        }

        return round(($clockOut - $clockIn) / 3600, 2);
    }
}
