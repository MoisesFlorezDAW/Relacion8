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
$datos = $usuario;
$errores = [];
$erroresClave = [];
$mensajeClave = "";

if (isset($_POST["guardar"])) {
    $enviados = leeDatosPost();
    $enviados["nick"] = $usuario["nick"];
    $datos = validaDatosUsuario($enviados, false, $acl, $errores) + $usuario;
    $datos["foto"] = $usuario["foto"];
    validaFoto($errores);

    if ($usuario["cod_acl"] === false) {
        $errores["general"] = "El usuario no esta registrado en la ACL";
    }

    if (count($errores) == 0) {
        $fotoNueva = "";
        if (hayFotoSubida()) {
            $fotoNueva = guardaFoto();
            if ($fotoNueva === false) {
                $fotoNueva = "";
                $errores["foto"] = "No se pudo guardar la foto";
            }
        }
    }

    if (count($errores) == 0) {
        $fecha = $datos["fecha_nacimiento"] === "" ? null : $datos["fecha_nacimiento"];
        $fotoFinal = $fotoNueva !== "" ? $fotoNueva : $usuario["foto"];

        $bd->begin_transaction();
        $correcto = false;

        $sentencia = $bd->prepare(
            "UPDATE usuarios SET nombre = ?, nif = ?, direccion = ?, poblacion = ?, provincia = ?, " .
            "cp = ?, fecha_nacimiento = ?, foto = ? WHERE cod_usuario = ?"
        );
        if ($sentencia) {
            $sentencia->bind_param(
                "ssssssssi",
                $datos["nombre"],
                $datos["nif"],
                $datos["direccion"],
                $datos["poblacion"],
                $datos["provincia"],
                $datos["cp"],
                $fecha,
                $fotoFinal,
                $usuario["cod_usuario"]
            );
            $correcto = $sentencia->execute();
            $sentencia->close();
        }

        if ($correcto) {
            $correcto = $acl->setNombre($usuario["cod_acl"], $datos["nombre"]);
        }
        if ($correcto) {
            $correcto = $acl->setUsuarioRole($usuario["cod_acl"], $datos["role"]);
        }

        if ($correcto) {
            $bd->commit();
            if ($fotoNueva !== "") {
                borraFoto($usuario["foto"]);
            }
            header("Location: /aplicacion/usuarios/verUsuario.php?cod={$usuario["cod_usuario"]}");
            exit;
        }

        $bd->rollback();
        borraFoto($fotoNueva);
        $errores["general"] = "No se pudo modificar el usuario";
    }
}

if (isset($_POST["cambiaClave"])) {
    $claves = [
        "contrasenia" => isset($_POST["contrasenia"]) && is_string($_POST["contrasenia"]) ? $_POST["contrasenia"] : "",
        "contrasenia2" => isset($_POST["contrasenia2"]) && is_string($_POST["contrasenia2"]) ? $_POST["contrasenia2"] : "",
    ];
    validaContrasenia($claves, $erroresClave);

    if ($usuario["cod_acl"] === false) {
        $erroresClave["general"] = "El usuario no esta registrado en la ACL";
    }

    if (count($erroresClave) == 0) {
        if ($acl->setContrasenia($usuario["cod_acl"], $claves["contrasenia"])) {
            $mensajeClave = "Contrasenia modificada correctamente";
        } else {
            $erroresClave["general"] = "No se pudo modificar la contrasenia";
        }
    }
}

$barraUbi = [
    ["TEXTO" => "Relacion 9", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Modificar usuario", "LINK" => ""],
];

inicioCabecera("Modificar usuario - Relacion 9");
cabecera();
finCabecera();

inicioCuerpo("Modificar usuario", $barraUbi);
cuerpo($datos, $errores, $erroresClave, $mensajeClave, $roles);
finCuerpo();

function cabecera()
{
}

function cuerpo(array $datos, array $errores, array $erroresClave, string $mensajeClave, array $roles)
{
    muestraErrores($errores);
    formularioUsuario($datos, $roles, "modificar", "modificarUsuario.php");

    echo "<h3>Cambiar contrasenia</h3>\n";
    muestraErrores($erroresClave);
    if ($mensajeClave !== "") {
        echo "<div style='color: green;'>$mensajeClave</div>\n";
    }
    echo "<form action='modificarUsuario.php' method='post'>\n";
    echo "<input type='hidden' name='cod' value='{$datos["cod_usuario"]}'>\n";
    echo "Nueva contrasenia: <input type='password' name='contrasenia' maxlength='30'><br />\n";
    echo "Confirmar contrasenia: <input type='password' name='contrasenia2' maxlength='30'><br />\n";
    echo "<button type='submit' name='cambiaClave'>Cambiar contrasenia</button>\n";
    echo "</form>\n<br />\n";

    echo "<a href='verUsuario.php?cod={$datos["cod_usuario"]}'>Ver usuario</a> - <a href='index.php'>Volver al listado</a>\n";
}
