<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa um colaborador vinculado à empresa.
 *
 * Um colaborador possui dados cadastrais básicos e está
 * associado a diversos lançamentos de ponto através da
 * relação {@see Employee::timeEntries()}.
 */
#[Fillable(['name', 'email', 'document', 'position', 'active'])]
class Employee extends Model
{
    /**
     * Conversões de atributos para tipos PHP nativos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    /**
     * Relação com os lançamentos de ponto deste colaborador.
     */
    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }
}
