<?php

require_once __DIR__ . '/../Database/Conexion.php';
require_once __DIR__ . '/../Utils/Validacion.php';
require_once __DIR__ . '/../Utils/Sanitizacion.php';
require_once __DIR__ . '/../Utils/FirmaOpenSSL.php';

class Usuario
{
    public ?int $id;
    public string $identidad;
    public string $nombre;
    public string $apellido;
    public int $edad;
    public string $sexo;
    public int $idPaisResidencia;
    public int $idNacionalidad;
    public string $email;
    public string $telefono;
    public string $observaciones;
    public string $fechaRegistro;
    /** @var int[] */
    public array $areasInteres;

    public function __construct(
        ?int $id = null,
        string $identidad = '',
        string $nombre = '',
        string $apellido = '',
        int $edad = 0,
        string $sexo = '',
        int $idPaisResidencia = 0,
        int $idNacionalidad = 0,
        string $email = '',
        string $telefono = '',
        string $observaciones = '',
        string $fechaRegistro = '',
        array $areasInteres = []
    ) {
        $this->id = $id;
        $this->identidad = Sanitizacion::identidad($identidad);
        $this->nombre = Sanitizacion::titleCase($nombre);
        $this->apellido = Sanitizacion::titleCase($apellido);
        $this->edad = Sanitizacion::entero($edad);
        $this->sexo = Sanitizacion::sexo($sexo);
        $this->idPaisResidencia = Sanitizacion::entero($idPaisResidencia);
        $this->idNacionalidad = Sanitizacion::entero($idNacionalidad);
        $this->email = Sanitizacion::email($email);
        $this->telefono = Sanitizacion::telefono($telefono);
        $this->observaciones = Sanitizacion::texto($observaciones);
        $this->fechaRegistro = trim($fechaRegistro);
        $this->areasInteres = Sanitizacion::areas($areasInteres);
    }

    public function validar(): array
    {
        $errores = [];

        foreach ([
            Validacion::identidad($this->identidad),
            Validacion::nombre($this->nombre, 'El nombre'),
            Validacion::nombre($this->apellido, 'El apellido'),
            Validacion::edad($this->edad),
            Validacion::sexo($this->sexo),
            Validacion::paisId($this->idPaisResidencia, 'El pais de residencia'),
            Validacion::paisId($this->idNacionalidad, 'La nacionalidad'),
            Validacion::email($this->email),
            Validacion::telefono($this->telefono),
            Validacion::observaciones($this->observaciones),
            Validacion::areas($this->areasInteres),
        ] as $error) {
            if ($error !== null) {
                $errores[] = $error;
            }
        }

        return $errores;
    }

    public function guardar(): int
    {
        $cadenaFirma = FirmaOpenSSL::cadenaAFirmar(
            $this->nombre,
            $this->identidad,
            $this->email,
            $this->telefono,
            $this->sexo
        );
        $firma = FirmaOpenSSL::firmar($cadenaFirma);
        $fecha = $this->fechaRegistro !== ''
            ? $this->fechaRegistro
            : date('Y-m-d H:i:s');

        $db = DB::obtener();
        $db->beginTransaction();

        try {
            $id = $db->insertSeguro(
                'INSERT INTO inscriptores
                    (identidad, nombre, apellido, edad, sexo, id_pais_residencia, id_nacionalidad,
                     email, telefono, observaciones, fecha_registro, firma_datos)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $this->identidad,
                    $this->nombre,
                    $this->apellido,
                    $this->edad,
                    $this->sexo,
                    $this->idPaisResidencia,
                    $this->idNacionalidad,
                    $this->email,
                    $this->telefono,
                    $this->observaciones,
                    $fecha,
                    $firma,
                ]
            );

            foreach ($this->areasInteres as $idArea) {
                $db->insertSeguro(
                    'INSERT INTO inscriptor_areas (id_inscriptor, id_area) VALUES (?, ?)',
                    [$id, $idArea]
                );
            }

            $db->commit();

            return $id;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function listarPaises(): array
    {
        return DB::obtener()->query('SELECT id, nombre FROM paises ORDER BY nombre ASC');
    }

    public static function listarAreas(): array
    {
        return DB::obtener()->query('SELECT id, area FROM areas_interes ORDER BY area ASC');
    }

    public static function listarReporte(): array
    {
        $sql = 'SELECT
                    i.id,
                    i.identidad,
                    i.nombre,
                    i.apellido,
                    i.edad,
                    i.sexo,
                    pr.nombre AS pais_residencia,
                    na.nombre AS nacionalidad,
                    i.email,
                    i.telefono,
                    i.observaciones,
                    i.fecha_registro,
                    i.firma_datos,
                    GROUP_CONCAT(ai.area ORDER BY ai.area SEPARATOR \', \') AS temas_interes
                FROM inscriptores i
                INNER JOIN paises pr ON pr.id = i.id_pais_residencia
                INNER JOIN paises na ON na.id = i.id_nacionalidad
                LEFT JOIN inscriptor_areas ia ON ia.id_inscriptor = i.id
                LEFT JOIN areas_interes ai ON ai.id = ia.id_area
                GROUP BY i.id
                ORDER BY i.fecha_registro DESC';

        $filas = DB::obtener()->query($sql);

        foreach ($filas as &$fila) {
            $cadena = FirmaOpenSSL::cadenaAFirmar(
                $fila['nombre'],
                $fila['identidad'],
                $fila['email'],
                $fila['telefono'],
                $fila['sexo']
            );
            $fila['integridad_ok'] = FirmaOpenSSL::verificar($cadena, $fila['firma_datos']);
        }
        unset($fila);

        return $filas;
    }
}
