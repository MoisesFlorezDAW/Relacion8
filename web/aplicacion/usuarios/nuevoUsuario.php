<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once dirname(__FILE__) . "/funcionesUsuarios.php";

exigePermisos([2, 3]);

$datos = datosVacios();
$errores = [];
$roles = $acl->dameRoles();

if (isset($_POST["guardar"])) {
    $datos = validaDatosUsuario(leeDatosPost(), true, $acl, $errores) + datosVacios();
    validaFoto($errores);

    if (count($errores) == 0) {
        $comprueba = $bd->prepare("SELECT cod_usuario FROM usuarios WHERE nick = ?");
        if ($comprueba) {
            $comprueba->bind_param("s", $datos["nick"]);
            $comprueba->execute();
            $existe = $comprueba->get_result();
            if ($existe && $existe->num_rows > 0) {
                $errores["nick"] = "Ya existe un usuario con ese nick";
            }
            $comprueba->close();
        }
    }

    if (count($errores) == 0) {
        $foto = "";
        if (hayFotoSubida()) {
            $foto = guardaFoto();
            if ($foto === false) {
                $foto = "";
                $errores["foto"] = "No se pudo guardar la foto";
            }
        }
    }

    if (count($errores) == 0) {
        $fecha = $datos["fecha_nacimiento"] === "" ? null : $datos["fecha_nacimiento"];
        $contrasenia = $datos["contrasenia"];

        $bd->begin_transaction();
        $correcto = false;
        $codNuevo = 0;

        $sentencia = $bd->prepare(
            "INSERT INTO usuarios (nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento, foto) " .
            "VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if ($sentencia) {
            $sentencia->bind_param(
                "sssssssss",
                $datos["nick"],
                $datos["nombre"],
                $datos["nif"],
                $datos["direccion"],
                $datos["poblacion"],
                $datos["provincia"],
                $datos["cp"],
                $fecha,
                $foto
            );
            $correcto = $sentencia->execute();
            $codNuevo = $bd->insert_id;
            $sentencia->close();
        }

        if ($correcto) {
            $correcto = $acl->anadirUsuario($datos["nombre"], $datos["nick"], $contrasenia, $datos["role"]);
        }

        if ($correcto) {
            $bd->commit();
            header("Location: /aplicacion/usuarios/verUsuario.php?cod=$codNuevo");
            exit;
        }

        $bd->rollback();
        borraFoto($foto);
        $errores["general"] = "No se pudo crear el usuario";
    }

    $datos["foto"] = "";
}

$barraUbi = [
    ["TEXTO" => "Relacion 9", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Nuevo usuario", "LINK" => ""],
];

inicioCabecera("Nuevo usuario - Relacion 9");
cabecera();
finCabecera();

inicioCuerpo("Nuevo usuario", $barraUbi);
cuerpo($datos, $errores, $roles);
finCuerpo();

function cabecera()
{
}

function cuerpo(array $datos, array $errores, array $roles)
{
    muestraErrores($errores);
    formularioUsuario($datos, $roles, "nuevo", "nuevoUsuario.php");
    echo "<br /><a href='index.php'>Volver al listado</a>\n";
}
