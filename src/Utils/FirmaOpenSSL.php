<?php

class FirmaOpenSSL
{
    private static function directorioClaves(): string
    {
        return __DIR__ . '/../../keys';
    }

    private static function rutaPrivada(): string
    {
        return self::directorioClaves() . '/private.pem';
    }

    private static function rutaPublica(): string
    {
        return self::directorioClaves() . '/public.pem';
    }

    public static function asegurarClaves(): void
    {
        $directorio = self::directorioClaves();
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        if (file_exists(self::rutaPrivada()) && file_exists(self::rutaPublica())) {
            return;
        }

        $config = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $recurso = openssl_pkey_new($config);
        if ($recurso === false) {
            throw new RuntimeException('No se pudieron generar las claves OpenSSL.');
        }

        openssl_pkey_export($recurso, $privada);
        $detalles = openssl_pkey_get_details($recurso);
        $publica = $detalles['key'] ?? '';

        file_put_contents(self::rutaPrivada(), $privada);
        file_put_contents(self::rutaPublica(), $publica);
    }

    public static function cadenaAFirmar(
        string $nombre,
        string $identidad,
        string $email,
        string $telefono,
        string $sexo
    ): string {
        return implode('|', [$nombre, $identidad, $email, $telefono, $sexo]);
    }

    public static function firmar(string $datos): string
    {
        self::asegurarClaves();

        $privada = openssl_pkey_get_private(file_get_contents(self::rutaPrivada()));
        if ($privada === false) {
            throw new RuntimeException('No se pudo cargar la clave privada.');
        }

        $firma = '';
        if (!openssl_sign($datos, $firma, $privada, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('No se pudo firmar la informacion.');
        }

        return base64_encode($firma);
    }

    public static function verificar(string $datos, string $firmaBase64): bool
    {
        if ($firmaBase64 === '') {
            return false;
        }

        self::asegurarClaves();

        $publica = openssl_pkey_get_public(file_get_contents(self::rutaPublica()));
        if ($publica === false) {
            return false;
        }

        $resultado = openssl_verify(
            $datos,
            base64_decode($firmaBase64, true) ?: '',
            $publica,
            OPENSSL_ALGO_SHA256
        );

        return $resultado === 1;
    }
}
