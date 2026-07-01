<?php

class Validacion
{
    public static function identidad(string $valor): ?string
    {
        $valor = trim($valor);
        if ($valor === '') {
            return 'La identidad es obligatoria.';
        }
        if (!preg_match('/^[0-9A-Za-z\-]{5,20}$/', $valor)) {
            return 'La identidad debe tener entre 5 y 20 caracteres alfanumericos.';
        }

        return null;
    }

    public static function nombre(string $valor, string $etiqueta = 'El nombre'): ?string
    {
        $valor = trim($valor);
        if ($valor === '') {
            return $etiqueta . ' es obligatorio.';
        }
        if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,100}$/u', $valor)) {
            return $etiqueta . ' solo puede contener letras y espacios.';
        }

        return null;
    }

    public static function edad($valor): ?string
    {
        if (!is_numeric($valor)) {
            return 'La edad debe ser numerica.';
        }

        $edad = (int) $valor;
        if ($edad < 1 || $edad > 120) {
            return 'La edad debe estar entre 1 y 120 anos.';
        }

        return null;
    }

    public static function sexo(string $valor): ?string
    {
        $permitidos = ['Masculino', 'Femenino', 'Otro'];
        if (!in_array($valor, $permitidos, true)) {
            return 'Selecciona un sexo valido.';
        }

        return null;
    }

    public static function paisId($valor, string $etiqueta): ?string
    {
        if (!is_numeric($valor) || (int) $valor <= 0) {
            return $etiqueta . ' es obligatorio.';
        }

        return null;
    }

    public static function email(string $valor): ?string
    {
        $valor = trim($valor);
        if ($valor === '') {
            return 'El correo es obligatorio.';
        }
        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            return 'El formato del correo no es valido.';
        }

        return null;
    }

    public static function telefono(string $valor): ?string
    {
        $valor = preg_replace('/\s+/', '', trim($valor));
        if ($valor === '') {
            return 'El celular es obligatorio.';
        }
        if (!preg_match('/^[0-9]{8,15}$/', $valor)) {
            return 'El celular debe contener entre 8 y 15 digitos numericos.';
        }

        return null;
    }

    public static function observaciones(string $valor): ?string
    {
        if (trim($valor) === '') {
            return 'Las observaciones o consulta son obligatorias.';
        }

        return null;
    }

    public static function areas(array $areas): ?string
    {
        if (count($areas) === 0) {
            return 'Selecciona al menos un tema tecnologico de interes.';
        }

        return null;
    }
}
