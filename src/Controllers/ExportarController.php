<?php

require_once __DIR__ . '/../Models/Usuario.php';

$inscriptores = Usuario::listarReporte();

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="reporte_inscriptores.xls"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
echo "ID\tIdentidad\tNombre\tApellido\tEdad\tSexo\tPais Residencia\tNacionalidad\tCorreo\tCelular\tTemas de Interes\tObservaciones\tFecha Registro\tIntegridad\n";

foreach ($inscriptores as $fila) {
    echo implode("\t", [
        $fila['id'],
        $fila['identidad'],
        $fila['nombre'],
        $fila['apellido'],
        $fila['edad'],
        $fila['sexo'],
        $fila['pais_residencia'],
        $fila['nacionalidad'],
        $fila['email'],
        $fila['telefono'],
        $fila['temas_interes'] ?? '',
        str_replace(["\r", "\n", "\t"], ' ', $fila['observaciones']),
        $fila['fecha_registro'],
        !empty($fila['integridad_ok']) ? 'Integra' : 'Comprometida',
    ]) . "\n";
}

exit;
