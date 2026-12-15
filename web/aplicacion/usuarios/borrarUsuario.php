<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once dirname(__FILE__) . "/funcionesUsuarios.php";

exigePermisos([2, 3]);

$cod = dameCodigo();
$usuario = $cod === false ? false : cargaUsuario($bd, $acl, $cod);

if ($usuario === false) {
    paginaError("El usuario indicado no existe");
    exit;
}

$roles = $acl->dameRoles();
$errores = [];

if ($usuario["borrado"]) {
    $errores["general"] = "Este usuario ya esta borrado";
}

if (isset($_POST["confirmar"]) && count($errores) == 0) {
    $bd->begin_transaction();
    $correcto = false;

    $sentencia = $bd->prepare("UPDATE usuarios SET borrado = 1 WHERE cod_usuario = ?");
    if ($sentencia) {
        $sentencia->bind_param("i", $usuario["cod_usuario"]);
        $correcto = $sentencia->execute();
        $sentencia->close();
    }

    if ($correcto) {
        $correcto = $usuario["cod_acl"] !== false && $acl->setBorrado($usuario["cod_acl"], true);
    }

    if ($correcto) {
        $bd->commit();
        header("Location: /aplicacion/usuarios/verUsuario.php?cod={$usuario["cod_usuario"]}");
        exit;
    }

    $bd->rollback();
    $errores["general"] = "No se pudo borrar el usuario";
}

$barraUbi = [
    ["TEXTO" => "Relacion 9", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Borrar usuario", "LINK" => ""],
];

inicioCabecera("Borrar usuario - Relacion 9");
cabecera();
finCabecera();

inicioCuerpo("Borrar usuario", $barraUbi);
cuerpo($usuario, $errores, $roles);
finCuerpo();

function cabecera()
{
}

function cuerpo(array $usuario, array $errores, array $roles)
{
    muestraErrores($errores);
    formularioUsuario($usuario, $roles, "ver", "borrarUsuario.php");
    echo "<br />\n";

    if (!$usuario["borrado"]) {
        echo "<form action='borrarUsuario.php' method='post'>\n";
        echo "<input type='hidden' name='cod' value='{$usuario["cod_usuario"]}'>\n";
        echo "<p>Seguro que quieres borrar a este usuario?</p>\n";
        echo "<button type='submit' name='confirmar'>Confirmar borrado</button>\n";
        echo "</form>\n<br />\n";
    }

    echo "<a href='verUsuario.php?cod={$usuario["cod_usuario"]}'>Ver usuario</a> - <a href='index.php'>Volver al listado</a>\n";
}
