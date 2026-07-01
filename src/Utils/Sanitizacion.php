<?php

class Sanitizacion
{
    public static function texto(string $valor): string
    {
        return trim(strip_tags($valor));
    }

    public static function entero($valor): int
    {
        return (int) filter_var($valor, FILTER_SANITIZE_NUMBER_INT);
    }

    public static function email(string $valor): string
    {
        return strtolower(trim(filter_var($valor, FILTER_SANITIZE_EMAIL)));
    }

    public static function telefono(string $valor): string
    {
        return preg_replace('/\D+/', '', trim($valor));
    }

    public static function identidad(string $valor): string
    {
        return strtoupper(trim($valor));
    }

    public static function titleCase(string $valor): string
    {
        $valor = self::texto($valor);

        return mb_convert_case($valor, MB_CASE_TITLE, 'UTF-8');
    }

    public static function sexo(string $valor): string
    {
        $permitidos = ['Masculino', 'Femenino', 'Otro'];

        return in_array($valor, $permitidos, true) ? $valor : '';
    }

    public static function areas(array $areas): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn ($id) => self::entero($id),
            $areas
        ), static fn ($id) => $id > 0)));
    }
}
