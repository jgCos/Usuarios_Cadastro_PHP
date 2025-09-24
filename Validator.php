<?php

class Validator
{
    public static function validarEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validarSenhaForte(string $senha): bool
    {
        $temMinimo8 = strlen($senha) >= 8;
        $temNumero = preg_match('/[0-9]/', $senha);
        $temMaiuscula = preg_match('/[A-Z]/', $senha);

        return $temMinimo8 && $temNumero && $temMaiuscula;
    }
}
