<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once dirname(__FILE__) . "/funcionesUsuarios.php";

exigePermisos([2]);

$cod = dameCodigo();
$usuario = $cod === false ? false : cargaUsuario($bd, $acl, $cod);

if ($usuario === false) {
    paginaError("El usuario indicado no existe");
    exit;
}

$roles = $acl->dameRoles();

$barraUbi = [
    ["TEXTO" => "Relacion 9", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Ver usuario", "LINK" => ""],
];

inicioCabecera("Ver usuario - Relacion 9");
cabecera();
finCabecera();

inicioCuerpo("Ver usuario", $barraUbi);
cuerpo($usuario, $roles, $acceso->puedePermiso(3));
finCuerpo();

function cabecera()
{
}

function cuerpo(array $usuario, array $roles, bool $puedeEditar)
{
    if ($usuario["borrado"]) {
        echo "<div style='color: red;'>Este usuario esta borrado</div>\n";
    }
    formularioUsuario($usuario, $roles, "ver", "verUsuario.php");
    echo "<br />\n";
    if ($puedeEditar) {
        echo "<a href='modificarUsuario.php?cod={$usuario["cod_usuario"]}'>Modificar</a> - ";
        if (!$usuario["borrado"]) {
            echo "<a href='borrarUsuario.php?cod={$usuario["cod_usuario"]}'>Borrar</a> - ";
        }
    }
    echo "<a href='index.php'>Volver al listado</a>\n";
}
