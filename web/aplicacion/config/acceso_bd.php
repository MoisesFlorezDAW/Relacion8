<?php
$entorno = [];
if (is_file(RUTABASE . "/.env")) {
    $leido = parse_ini_file(RUTABASE . "/.env", false, INI_SCANNER_RAW);
    if ($leido !== false) {
        $entorno = $leido;
    }
}

function dameVariableEntorno(array $entorno, string $clave, string $defecto): string
{
    $valor = getenv($clave);
    if ($valor === false || $valor === "") {
        $valor = $entorno[$clave] ?? $defecto;
    }
    return mb_trim((string) $valor);
}

$bd_servidor = dameVariableEntorno($entorno, "MYSQL_HOST", "localhost");
$bd_usuario = dameVariableEntorno($entorno, "MYSQL_USER", "");
$bd_contrasenia = dameVariableEntorno($entorno, "MYSQL_PASSWORD", "");
$bd_nombre = dameVariableEntorno($entorno, "MYSQL_DATABASE", "");
