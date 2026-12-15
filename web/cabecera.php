<?php
define("RUTABASE", dirname(__FILE__));
define("MODO_TRABAJO", "desarrollo");

const COLORESTEXTO = [
    'black' => ['nombre' => 'negro', 'rgb' => [0, 0, 0]],
    'white' => ['nombre' => 'blanco', 'rgb' => [255, 255, 255]],
    'red' => ['nombre' => 'rojo', 'rgb' => [255, 0, 0]],
    'blue' => ['nombre' => 'azul', 'rgb' => [0, 0, 255]],
    'green' => ['nombre' => 'verde', 'rgb' => [0, 128, 0]]
];

const COLORESFONDO = [
    'white' => ['nombre' => 'blanco', 'rgb' => [255, 255, 255]],
    'black' => ['nombre' => 'negro', 'rgb' => [0, 0, 0]],
    'red' => ['nombre' => 'rojo', 'rgb' => [255, 0, 0]],
    'blue' => ['nombre' => 'azul', 'rgb' => [0, 0, 255]],
    'green' => ['nombre' => 'verde', 'rgb' => [0, 128, 0]]
];

if (MODO_TRABAJO == "produccion") {
    error_reporting(0);
} else {
    error_reporting(E_ALL);
}
date_default_timezone_set("Europe/Madrid"); // Para textarea de verTexto
require_once RUTABASE . "/scripts/librerias/validacion.php";

spl_autoload_register(function (string $clase) {
    $rutas = ["/scripts/clases/", "/aplicacion/clases/"];
    foreach ($rutas as $ruta) {
        $fichero = RUTABASE . $ruta . $clase . ".php";
        if (file_exists($fichero)) {
            require_once $fichero;
            return;
        }
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(RUTABASE . "/aplicacion/plantilla/plantilla.php");

function dameColorFondo(): string
{
    if (isset($_COOKIE['colorFondo']) && is_string($_COOKIE['colorFondo']) && isset(COLORESFONDO[$_COOKIE['colorFondo']])) {
        return $_COOKIE['colorFondo'];
    }
    return "white";
}

function dameColorTexto(): string
{
    if (isset($_COOKIE['colorTexto']) && is_string($_COOKIE['colorTexto']) && isset(COLORESTEXTO[$_COOKIE['colorTexto']])) {
        return $_COOKIE['colorTexto'];
    }
    return "black";
}

require_once RUTABASE . "/aplicacion/config/acceso_bd.php";

mysqli_report(MYSQLI_REPORT_OFF);

$bd = new mysqli($bd_servidor, $bd_usuario, $bd_contrasenia, $bd_nombre);
if ($bd->connect_errno == 0) {
    $bd->set_charset("utf8mb4");
}

$acl = new ACLBD($bd_servidor, $bd_usuario, $bd_contrasenia, $bd_nombre);
$acceso = new Acceso();