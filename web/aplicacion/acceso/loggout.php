<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

// Quita el usuario registrado en sesión y vuelve a la página principal
$acceso->quitarRegistroUsuario();

header("Location: /index.php");
exit;