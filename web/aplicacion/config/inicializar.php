<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$roles = [
    "normales" => [1 => true],
    "consultores" => [1 => true, 2 => true],
    "administradores" => [1 => true, 2 => true, 3 => true],
];

$usuarios = [
    ["moises", "Moises", "moises", "administradores"],
    ["profesor", "Profesor", "profe", "consultores"],
    ["alumno", "Alumno", "alum", "normales"],
];

$mensajes = [];

foreach ($roles as $nombre => $permisos) {
    if ($acl->anadirRole($nombre, $permisos)) {
        $mensajes[] = "Role $nombre creado";
    } else {
        $mensajes[] = "Role $nombre ya existia o no se pudo crear";
    }
}

foreach ($usuarios as [$nick, $nombre, $contrasenia, $role]) {
    $codRole = $acl->getCodRole($role);
    if ($codRole === false) {
        $mensajes[] = "Usuario $nick: no existe el role $role";
        continue;
    }

    if ($acl->anadirUsuario($nombre, $nick, $contrasenia, $codRole)) {
        $mensajes[] = "Usuario $nick creado en la ACL";
    } else {
        $mensajes[] = "Usuario $nick ya existia en la ACL o no se pudo crear";
    }

    $sentencia = $bd->prepare("INSERT IGNORE INTO usuarios (nick, nombre) VALUES (?, ?)");
    if ($sentencia) {
        $sentencia->bind_param("ss", $nick, $nombre);
        $sentencia->execute();
        $mensajes[] = "Usuario $nick sincronizado en la tabla usuarios";
        $sentencia->close();
    }
}

inicioCabecera("Inicializar - Relacion 9");
cabecera();
finCabecera();

inicioCuerpo("Inicializar", [
    ["TEXTO" => "Relacion 9", "LINK" => "/index.php"],
    ["TEXTO" => "Inicializar", "LINK" => ""],
]);
cuerpo($mensajes);
finCuerpo();

function cabecera()
{
}

function cuerpo(array $mensajes)
{
    echo "<ul>\n";
    foreach ($mensajes as $mensaje) {
        echo "<li>$mensaje</li>\n";
    }
    echo "</ul>\n";
}
