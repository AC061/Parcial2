<?php

require_once __DIR__ . '/../Models/Usuario.php';

$inscriptores = Usuario::listarReporte();

function esc(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
