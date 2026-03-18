<?php

namespace App\Services;

/**
 * Genera contraseñas que cumplan: 8 caracteres, alfanuméricos,
 * al menos una mayúscula y un carácter especial.
 */
class PasswordService
{
    private const LENGTH = 8;
    private const UPPERS = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    private const LOWERS = 'abcdefghjkmnpqrstuvwxyz';
    private const DIGITS = '23456789';
    private const SPECIAL = '!@#$%&*';

    public function generar(): string
    {
        $pool = self::LOWERS . self::DIGITS;
        $password = '';

        $password .= self::UPPERS[random_int(0, strlen(self::UPPERS) - 1)];
        $password .= self::SPECIAL[random_int(0, strlen(self::SPECIAL) - 1)];

        for ($i = strlen($password); $i < self::LENGTH; $i++) {
            $password .= $pool[random_int(0, strlen($pool) - 1)];
        }

        return str_shuffle($password);
    }
}
