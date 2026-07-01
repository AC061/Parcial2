<?php

require_once __DIR__ . '/src/Controllers/ReporteController.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inscriptores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="src/css/estilos.css">
</head>
<body>
    <header class="hero-header text-white py-4 mb-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 mb-1">Reporte de inscriptores</h1>
                <p class="mb-0 opacity-75">Auditoria de integridad con firma OpenSSL</p>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-light btn-sm">Volver al formulario</a>
                <a href="src/Controllers/ExportarController.php" class="btn btn-success btn-sm">Exportar a Excel</a>
            </div>
        </div>
    </header>

    <main class="container pb-5">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-4 align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="indicador integridad-ok" title="Integridad valida"></span>
                        <span>Datos con integridad completa</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="indicador integridad-error" title="Integridad comprometida"></span>
                        <span>Datos comprometidos o alterados</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive card border-0 shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Estado</th>
                        <th>Identidad</th>
                        <th>Nombre completo</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Pais</th>
                        <th>Nacionalidad</th>
                        <th>Correo</th>
                        <th>Celular</th>
                        <th>Temas de interes</th>
                        <th>Observaciones</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($inscriptores) === 0): ?>
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">No hay inscripciones registradas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($inscriptores as $fila): ?>
                            <?php $ok = !empty($fila['integridad_ok']); ?>
                            <tr>
                                <td>
                                    <span class="indicador <?= $ok ? 'integridad-ok' : 'integridad-error' ?>"
                                          title="<?= $ok ? 'Integridad valida' : 'Datos comprometidos' ?>"></span>
                                </td>
                                <td><?= esc($fila['identidad']) ?></td>
                                <td><?= esc($fila['nombre'] . ' ' . $fila['apellido']) ?></td>
                                <td><?= (int) $fila['edad'] ?></td>
                                <td><?= esc($fila['sexo']) ?></td>
                                <td><?= esc($fila['pais_residencia']) ?></td>
                                <td><?= esc($fila['nacionalidad']) ?></td>
                                <td><?= esc($fila['email']) ?></td>
                                <td><?= esc($fila['telefono']) ?></td>
                                <td><?= esc($fila['temas_interes'] ?? '') ?></td>
                                <td><?= esc($fila['observaciones']) ?></td>
                                <td><?= esc($fila['fecha_registro']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="site-footer text-center py-3">
        <div class="container">
            <small>&copy; <?= date('Y') ?> iTECH. All rights reserved. | contacto@itech.edu</small>
        </div>
    </footer>
</body>
</html>
