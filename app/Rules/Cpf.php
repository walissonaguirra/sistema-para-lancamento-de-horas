<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Regra de validação de CPF brasileiro.
 *
 * Aceita CPF formatado (`000.000.000-00`) ou apenas dígitos.
 * Rejeita sequências repetidas (`111.111.111-11`) e valida os
 * dois dígitos verificadores com o algoritmo módulo 11.
 */
class Cpf implements ValidationRule
{
    /**
     * Executa a validação.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('validation.cpf')->translate();

            return;
        }

        $cpf = preg_replace('/\D/', '', $value) ?? '';

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            $fail('validation.cpf')->translate();

            return;
        }

        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($i = 0; $i < $t; $i++) {
                $sum += (int) $cpf[$i] * (($t + 1) - $i);
            }
            $digit = ((10 * $sum) % 11) % 10;
            if ((int) $cpf[$t] !== $digit) {
                $fail('validation.cpf')->translate();

                return;
            }
        }
    }
}
