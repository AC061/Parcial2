<?php

require_once __DIR__ . '/src/Models/Usuario.php';

$paises = Usuario::listarPaises();
$areas = Usuario::listarAreas();
$fechaActual = date('d/m/Y');
$anioActual = date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripcion al Evento iTECH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="src/css/estilos.css">
</head>
<body>
    <header class="hero-header text-white py-4 mb-4">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="h3 mb-1">Formulario de Inscripcion</h1>
                    <p class="mb-0 opacity-75">Evento tecnologico iTECH - Fecha: <?= htmlspecialchars($fechaActual) ?></p>
                </div>
                <a href="reporte.php" class="btn btn-light btn-sm">Ver reporte</a>
            </div>
        </div>
    </header>

    <main class="container pb-5">
        <div class="row g-4">
            <div class="col-12 col-xl-7">
                <div class="card form-card shadow-sm border-0">
                    <div class="card-header bg-transparent fw-semibold">Datos del inscriptor</div>
                    <div class="card-body">
                        <form id="formInscripcion" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="identidad" class="form-label">Identidad</label>
                                    <input type="text" class="form-control" id="identidad" name="identidad"
                                           maxlength="20" required placeholder="Documento de identidad">
                                </div>
                                <div class="col-md-6">
                                    <label for="edad" class="form-label">Edad</label>
                                    <input type="number" class="form-control" id="edad" name="edad"
                                           min="1" max="120" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre"
                                           maxlength="100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="apellido" class="form-label">Apellido</label>
                                    <input type="text" class="form-control" id="apellido" name="apellido"
                                           maxlength="100" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label d-block">Sexo</label>
                                    <div class="d-flex flex-wrap gap-3 pt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sexo" id="sexoM" value="Masculino" required>
                                            <label class="form-check-label" for="sexoM">Masculino</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sexo" id="sexoF" value="Femenino">
                                            <label class="form-check-label" for="sexoF">Femenino</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sexo" id="sexoO" value="Otro">
                                            <label class="form-check-label" for="sexoO">Otro</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="id_pais_residencia" class="form-label">Pais de residencia</label>
                                    <select class="form-select" id="id_pais_residencia" name="id_pais_residencia" required>
                                        <option value="">Seleccione un pais</option>
                                        <?php foreach ($paises as $pais): ?>
                                            <option value="<?= (int) $pais['id'] ?>"><?= htmlspecialchars($pais['nombre']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="id_nacionalidad" class="form-label">Nacionalidad</label>
                                    <select class="form-select" id="id_nacionalidad" name="id_nacionalidad" required>
                                        <option value="">Seleccione una nacionalidad</option>
                                        <?php foreach ($paises as $pais): ?>
                                            <option value="<?= (int) $pais['id'] ?>"><?= htmlspecialchars($pais['nombre']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Correo</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           maxlength="150" required placeholder="correo@ejemplo.com">
                                </div>
                                <div class="col-md-6">
                                    <label for="telefono" class="form-label">Celular</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono"
                                           maxlength="15" required placeholder="88887777">
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="form-label fw-semibold">Temas tecnologicos que desea aprender</label>
                                <div class="row g-2 areas-grid">
                                    <?php foreach ($areas as $area): ?>
                                        <div class="col-md-6">
                                            <div class="form-check area-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="areas[]" id="area<?= (int) $area['id'] ?>"
                                                       value="<?= (int) $area['id'] ?>">
                                                <label class="form-check-label" for="area<?= (int) $area['id'] ?>">
                                                    <?= htmlspecialchars($area['area']) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label for="observaciones" class="form-label">Observaciones o consulta</label>
                                <textarea class="form-control" id="observaciones" name="observaciones"
                                          rows="4" required placeholder="Escribe tus comentarios sobre el evento"></textarea>
                            </div>

                            <input type="hidden" name="fecha_registro" value="<?= date('Y-m-d H:i:s') ?>">

                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button id="btnGuardar" type="submit" class="btn btn-primary px-4">Registrar inscripcion</button>
                                <button id="btnLimpiar" type="button" class="btn btn-outline-secondary">Limpiar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="info-panel card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5 text-primary">Informacion del evento</h2>
                        <p class="text-muted">Completa todos los campos para inscribirte en las charlas tecnologicas de iTECH.</p>
                        <ul class="list-unstyled info-list">
                            <li>Validacion en cliente y servidor</li>
                            <li>Datos firmados con OpenSSL</li>
                            <li>Reporte con indicadores de integridad</li>
                            <li>Exportacion a Excel disponible</li>
                        </ul>
                        <div class="alert alert-info mb-0">
                            Los nombres se guardan en formato Title Case y los datos sensibles se verifican en el reporte.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="site-footer text-center py-3">
        <div class="container">
            <small>&copy; <?= htmlspecialchars($anioActual) ?> iTECH. All rights reserved. | contacto@itech.edu</small>
        </div>
    </footer>

    <script src="node_modules/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script src="src/js/app.js"></script>
</body>
</html>
