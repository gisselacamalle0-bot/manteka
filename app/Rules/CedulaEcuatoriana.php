<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class CedulaEcuatoriana implements Rule
{
    /**
     * Determine if the validation rule passes.
     */
    public function passes($attribute, $value)
    {
        $cedula = preg_replace('/[^0-9]/', '', (string) $value);

        if (strlen($cedula) !== 10) {
            return false;
        }

        $provincia = intval(substr($cedula, 0, 2));
        if ($provincia < 1 || $provincia > 24) {
            return false;
        }

        $digits = str_split($cedula);
        $sum = 0;

        for ($i = 0; $i < 9; $i++) {
            $num = intval($digits[$i]);
            if ($i % 2 === 0) {
                $num *= 2;
                if ($num > 9) {
                    $num -= 9;
                }
            }
            $sum += $num;
        }

        $calculated = (10 - ($sum % 10)) % 10;
        $verifier = intval($digits[9]);

        return $calculated === $verifier;
    }

    /**
     * Get the validation error message.
     */
    public function message()
    {
        return 'La cédula no es válida.';
    }
}
