<?php

const CAMPOS_USUARIO = ["nick", "nombre", "nif", "direccion", "poblacion", "provincia", "cp", "fecha_nacimiento", "role"];

function exigePermisos(array $permisos): void
{
    global $acceso;

    if (!$acceso->hayUsuario()) {
        header("Location: /aplicacion/acceso/Login.php");
        exit;
    }

    foreach ($permisos as $permiso) {
        if (!$acceso->puedePermiso($permiso)) {
            paginaError("No tienes permiso para acceder a esta pagina");
            exit;
        }
    }
}

function leePost(string $clave): string
{
    if (isset($_POST[$clave]) && is_string($_POST[$clave])) {
        return mb_trim($_POST[$clave]);
    }
    return "";
}

function dameCodigo(): int|false
{
    $origen = $_GET["cod"] ?? $_POST["cod"] ?? null;
    if (!is_string($origen)) {
        return false;
    }
    return filter_var($origen, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}

function datosVacios(): array
{
    return [
        "nick" => "",
        "nombre" => "",
        "nif" => "",
        "direccion" => "",
        "poblacion" => "",
        "provincia" => "",
        "cp" => "00000",
        "fecha_nacimiento" => "",
        "role" => 0,
        "foto" => "",
    ];
}

function leeDatosPost(): array
{
    $datos = datosVacios();
    foreach (CAMPOS_USUARIO as $campo) {
        $datos[$campo] = leePost($campo);
    }
    $datos["contrasenia"] = isset($_POST["contrasenia"]) && is_string($_POST["contrasenia"]) ? $_POST["contrasenia"] : "";
    $datos["contrasenia2"] = isset($_POST["contrasenia2"]) && is_string($_POST["contrasenia2"]) ? $_POST["contrasenia2"] : "";
    return $datos;
}

function rutaFoto(string $foto): string
{
    if ($foto === "") {
        return "/imagenes/fotos/defecto.png";
    }
    return "/imagenes/fotos/" . $foto;
}

function cargaUsuario(mysqli $bd, ACLBD $acl, int $cod): array|false
{
    $sentencia = $bd->prepare(
        "SELECT cod_usuario, nick, nombre, nif, direccion, poblacion, provincia, cp, " .
        "DATE_FORMAT(fecha_nacimiento, '%Y-%m-%d') AS fecha_nacimiento, borrado, foto " .
        "FROM usuarios WHERE cod_usuario = ?"
    );
    if (!$sentencia) {
        return false;
    }
    $sentencia->bind_param("i", $cod);
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    $fila = $resultado ? $resultado->fetch_assoc() : null;
    $sentencia->close();

    if (is_null($fila)) {
        return false;
    }

    $fila["fecha_nacimiento"] = $fila["fecha_nacimiento"] ?? "";
    $fila["borrado"] = (int)$fila["borrado"];

    $codAcl = $acl->getCodUsuario($fila["nick"]);
    $fila["cod_acl"] = $codAcl;
    $fila["role"] = $codAcl === false ? 0 : (int)$acl->getUsuarioRole($codAcl);

    return $fila;
}

function validaFoto(array &$errores): bool
{
    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] === UPLOAD_ERR_NO_FILE) {
        return true;
    }

    $fichero = $_FILES["foto"];

    if ($fichero["error"] !== UPLOAD_ERR_OK) {
        $errores["foto"] = "Error al subir la foto";
        return false;
    }

    if ($fichero["size"] > 2 * 1024 * 1024) {
        $errores["foto"] = "La foto no puede superar los 2MB";
        return false;
    }

    if (!is_uploaded_file($fichero["tmp_name"])) {
        $errores["foto"] = "Fichero no valido";
        return false;
    }

    $info = getimagesize($fichero["tmp_name"]);
    if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true)) {
        $errores["foto"] = "La foto debe ser jpg, png o gif";
        return false;
    }

    return true;
}

function hayFotoSubida(): bool
{
    return isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK;
}

function guardaFoto(): string|false
{
    $info = getimagesize($_FILES["foto"]["tmp_name"]);
    if ($info === false) {
        return false;
    }

    $extensiones = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_GIF => "gif"];
    $nombre = mb_substr(bin2hex(random_bytes(10)), 0, 20) . "." . $extensiones[$info[2]];
    $destino = RUTABASE . "/imagenes/fotos/" . $nombre;

    if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {
        return false;
    }

    return $nombre;
}

function borraFoto(string $foto): void
{
    if ($foto === "") {
        return;
    }
    $ruta = RUTABASE . "/imagenes/fotos/" . basename($foto);
    if (is_file($ruta)) {
        unlink($ruta);
    }
}

function validaContrasenia(array $datos, array &$errores): void
{
    if (mb_strlen($datos["contrasenia"]) < 4 || mb_strlen($datos["contrasenia"]) > 30) {
        $errores["contrasenia"] = "La contrasenia debe tener entre 4 y 30 caracteres";
    } elseif ($datos["contrasenia"] !== $datos["contrasenia2"]) {
        $errores["contrasenia2"] = "Las contrasenias no coinciden";
    }
}

function validaDatosUsuario(array $datos, bool $nuevo, ACLBD $acl, array &$errores): array
{
    if ($nuevo) {
        $nick = mb_strtolower($datos["nick"]);
        if (!preg_match('/^[a-z0-9_]{3,50}$/', $nick)) {
            $errores["nick"] = "El nick debe tener entre 3 y 50 letras minusculas, numeros o _";
        } elseif ($acl->existeUsuario($nick)) {
            $errores["nick"] = "Ya existe un usuario con ese nick";
        }
        $datos["nick"] = $nick;

        validaContrasenia($datos, $errores);
    }

    $nombre = $datos["nombre"];
    if ($nombre === "" || !validaCadena($nombre, 50, "")) {
        $errores["nombre"] = "El nombre es obligatorio (maximo 50 caracteres)";
    }
    $datos["nombre"] = $nombre;

    $nif = mb_strtoupper($datos["nif"]);
    if ($nif !== "" && !preg_match('/^([0-9]{8}|[XYZ][0-9]{7})[A-Z]$/', $nif)) {
        $errores["nif"] = "NIF no valido";
    }
    $datos["nif"] = $nif;

    $limites = ["direccion" => 50, "poblacion" => 30, "provincia" => 30];
    foreach ($limites as $campo => $longitud) {
        $valor = $datos[$campo];
        if ($valor !== "" && !validaCadena($valor, $longitud, "")) {
            $errores[$campo] = "Valor no valido (maximo $longitud caracteres)";
        }
        $datos[$campo] = $valor;
    }

    if ($datos["cp"] === "") {
        $datos["cp"] = "00000";
    }
    if (!preg_match('/^[0-9]{5}$/', $datos["cp"])) {
        $errores["cp"] = "El codigo postal debe tener 5 digitos";
    }

    if ($datos["fecha_nacimiento"] !== "") {
        $fecha = date_create_from_format("!Y-m-d", $datos["fecha_nacimiento"]);
        $erroresFecha = date_get_last_errors();
        if ($fecha === false || ($erroresFecha !== false && ($erroresFecha["warning_count"] > 0 || $erroresFecha["error_count"] > 0))) {
            $errores["fecha_nacimiento"] = "Fecha no valida";
        } elseif ($fecha > date_create("today")) {
            $errores["fecha_nacimiento"] = "La fecha no puede ser futura";
        }
    }

    $role = filter_var($datos["role"], FILTER_VALIDATE_INT);
    if ($role === false || !$acl->existeRole($role)) {
        $errores["role"] = "Selecciona un role valido";
        $role = 0;
    }
    $datos["role"] = $role;

    return $datos;
}

function muestraErrores(array $errores): void
{
    if (count($errores) == 0) {
        return;
    }
    echo "<div style='color: red;'><ul>\n";
    foreach ($errores as $error) {
        echo "<li>$error</li>\n";
    }
    echo "</ul></div>\n";
}

function formularioUsuario(array $datos, array $roles, string $modo, string $accion): void
{
    $soloLectura = $modo === "ver" ? " readonly" : "";
    $deshabilitado = $modo === "ver" ? " disabled" : "";
    $nickSoloLectura = $modo === "nuevo" ? "" : " readonly";
    $foto = $datos["foto"] ?? "";

    echo "<form action='$accion' method='post' enctype='multipart/form-data'>\n";
    if ($modo !== "nuevo" && isset($datos["cod_usuario"])) {
        echo "<input type='hidden' name='cod' value='{$datos["cod_usuario"]}'>\n";
    }
    echo "<table>\n";
    echo "<tr><td>Nick</td><td><input type='text' name='nick' maxlength='50' value='{$datos["nick"]}'$nickSoloLectura></td></tr>\n";
    echo "<tr><td>Nombre</td><td><input type='text' name='nombre' maxlength='50' value='{$datos["nombre"]}'$soloLectura></td></tr>\n";
    echo "<tr><td>NIF</td><td><input type='text' name='nif' maxlength='10' value='{$datos["nif"]}'$soloLectura></td></tr>\n";
    echo "<tr><td>Direccion</td><td><input type='text' name='direccion' maxlength='50' value='{$datos["direccion"]}'$soloLectura></td></tr>\n";
    echo "<tr><td>Poblacion</td><td><input type='text' name='poblacion' maxlength='30' value='{$datos["poblacion"]}'$soloLectura></td></tr>\n";
    echo "<tr><td>Provincia</td><td><input type='text' name='provincia' maxlength='30' value='{$datos["provincia"]}'$soloLectura></td></tr>\n";
    echo "<tr><td>CP</td><td><input type='text' name='cp' maxlength='5' value='{$datos["cp"]}'$soloLectura></td></tr>\n";
    echo "<tr><td>Fecha de nacimiento</td><td><input type='date' name='fecha_nacimiento' value='{$datos["fecha_nacimiento"]}'$soloLectura></td></tr>\n";

    echo "<tr><td>Role</td><td><select name='role'$deshabilitado>\n";
    echo "<option value=''>-- Selecciona --</option>\n";
    foreach ($roles as $codRole => $nombreRole) {
        $seleccionado = ((int)$datos["role"] === $codRole) ? " selected" : "";
        echo "<option value='$codRole'$seleccionado>$nombreRole</option>\n";
    }
    echo "</select></td></tr>\n";

    if ($modo === "nuevo") {
        echo "<tr><td>Contrasenia</td><td><input type='password' name='contrasenia' maxlength='30'></td></tr>\n";
        echo "<tr><td>Confirmar contrasenia</td><td><input type='password' name='contrasenia2' maxlength='30'></td></tr>\n";
    }

    echo "<tr><td>Foto</td><td><img src='" . rutaFoto($foto) . "' width='100'><br>\n";
    if ($modo !== "ver") {
        echo "<input type='file' name='foto' accept='image/jpeg,image/png,image/gif'>\n";
    }
    echo "</td></tr>\n";

    if ($modo !== "ver") {
        echo "<tr><td></td><td><button type='submit' name='guardar'>Guardar</button></td></tr>\n";
    }
    echo "</table>\n";
    echo "</form>\n";
}
