<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Models/Usuario.php';

function responder(bool $success, string $message, string $accion, array $errors = [], $data = null): void
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'accion'  => $accion,
        'errors'  => $errors,
        'data'    => $data,
    ]);
    exit;
}

try {
    $accion = $_POST['Accion'] ?? $_GET['Accion'] ?? '';

    switch ($accion) {
        case 'Guardar':
            $areas = $_POST['areas'] ?? [];
            if (!is_array($areas)) {
                $areas = [$areas];
            }

            $usuario = new Usuario(
                null,
                $_POST['identidad'] ?? '',
                $_POST['nombre'] ?? '',
                $_POST['apellido'] ?? '',
                (int) ($_POST['edad'] ?? 0),
                $_POST['sexo'] ?? '',
                (int) ($_POST['id_pais_residencia'] ?? 0),
                (int) ($_POST['id_nacionalidad'] ?? 0),
                $_POST['email'] ?? '',
                $_POST['telefono'] ?? '',
                $_POST['observaciones'] ?? '',
                $_POST['fecha_registro'] ?? '',
                $areas
            );

            $errores = $usuario->validar();
            if (!empty($errores)) {
                responder(false, 'Datos invalidos. Revisa el formulario.', $accion, $errores);
            }

            $id = $usuario->guardar();
            responder(true, 'Inscripcion guardada correctamente.', $accion, [], ['id' => $id]);
            break;

        case 'ListarPaises':
            responder(true, 'Paises obtenidos.', $accion, [], Usuario::listarPaises());
            break;

        case 'ListarAreas':
            responder(true, 'Areas obtenidas.', $accion, [], Usuario::listarAreas());
            break;

        default:
            responder(false, 'Accion no reconocida.', (string) $accion, ['Accion invalida.']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    responder(false, 'Error en el servidor.', 'Error', [$e->getMessage()]);
}
