<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once dirname(__FILE__) . "/funcionesUsuarios.php";

exigePermisos([2]);

$ordenes = ["nick", "nombre", "provincia", "poblacion", "fecha_nacimiento"];

$filtroNick = isset($_GET["nick"]) && is_string($_GET["nick"]) ? mb_trim($_GET["nick"]) : "";
$filtroProvincia = isset($_GET["provincia"]) && is_string($_GET["provincia"]) ? mb_trim($_GET["provincia"]) : "";
$filtroBorrado = isset($_GET["borrado"]) && in_array($_GET["borrado"], ["0", "1"], true) ? $_GET["borrado"] : "";
$orden = isset($_GET["orden"]) && in_array($_GET["orden"], $ordenes, true) ? $_GET["orden"] : "nick";
$sentido = isset($_GET["sentido"]) && $_GET["sentido"] === "desc" ? "desc" : "asc";



$condiciones = [];
$tipos = "";
$valores = [];

if ($filtroNick !== "") {
    $condiciones[] = "nick LIKE ?";
    $tipos .= "s";
    $valores[] = "%" . $filtroNick . "%";
}
if ($filtroProvincia !== "") {
    $condiciones[] = "provincia LIKE ?";
    $tipos .= "s";
    $valores[] = "%" . $filtroProvincia . "%";
}
if ($filtroBorrado !== "") {
    $condiciones[] = "borrado = ?";
    $tipos .= "i";
    $valores[] = (int)$filtroBorrado;
}

$sql = "SELECT cod_usuario, nick, nombre, nif, poblacion, provincia, cp, " .
    "DATE_FORMAT(fecha_nacimiento, '%d/%m/%Y') AS fecha_nacimiento, borrado FROM usuarios";
if (count($condiciones) > 0) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}
$sql .= " ORDER BY $orden $sentido";

$usuarios = [];
$errorBD = "";
$sentencia = $bd->prepare($sql);
if ($sentencia) {
    if (count($valores) > 0) {
        $sentencia->bind_param($tipos, ...$valores);
    }
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    if ($resultado) {
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
    }
    $sentencia->close();
} else {
    $errorBD = "No se pudo consultar la base de datos";
}

$barraUbi = [
    ["TEXTO" => "Relacion 9", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
];

inicioCabecera("Usuarios - Relacion 9");
cabecera();
finCabecera();

inicioCuerpo("Usuarios", $barraUbi);
cuerpo($usuarios, $errorBD, $filtroNick, $filtroProvincia, $filtroBorrado, $orden, $sentido, $ordenes, $acceso->puedePermiso(3));
finCuerpo();

function cabecera()
{
?>
    <style>
        table.listado {
            border-collapse: collapse;
        }

        table.listado th,
        table.listado td {
            border: 1px solid #999;
            padding: 4px 8px;
        }
    </style>
<?php
}

function cuerpo(array $usuarios, string $errorBD, string $filtroNick, string $filtroProvincia, string $filtroBorrado, string $orden, string $sentido, array $ordenes, bool $puedeEditar)
{
    if ($errorBD !== "") {
        echo "<div style='color: red;'>$errorBD</div>\n";
    }

    echo "<form action='index.php' method='get'>\n";
    echo "Nick: <input type='text' name='nick' value='$filtroNick'> \n";
    echo "Provincia: <input type='text' name='provincia' value='$filtroProvincia'> \n";
    echo "Borrado: <select name='borrado'>\n";
    $opcionesBorrado = ["" => "Todos", "0" => "No", "1" => "Si"];
    foreach ($opcionesBorrado as $valor => $texto) {
        $seleccionado = ((string)$valor === $filtroBorrado) ? " selected" : "";
        echo "<option value='$valor'$seleccionado>$texto</option>\n";
    }
    echo "</select> \n";
    echo "Ordenar por: <select name='orden'>\n";
    foreach ($ordenes as $campo) {
        $seleccionado = ($campo === $orden) ? " selected" : "";
        echo "<option value='$campo'$seleccionado>$campo</option>\n";
    }
    echo "</select> \n";
    echo "<select name='sentido'>\n";
    echo "<option value='asc'" . ($sentido === "asc" ? " selected" : "") . ">Ascendente</option>\n";
    echo "<option value='desc'" . ($sentido === "desc" ? " selected" : "") . ">Descendente</option>\n";
    echo "</select> \n";
    echo "<button type='submit'>Filtrar</button> <a href='index.php'>Limpiar</a>\n";
    echo "</form>\n<br />\n";

    if ($puedeEditar) {
        echo "<a href='nuevoUsuario.php'>Nuevo usuario</a><br /><br />\n";
    }

    echo "<table class='listado'>\n";
    echo "<tr><th>Nick</th><th>Nombre</th><th>NIF</th><th>Poblacion</th><th>Provincia</th><th>CP</th><th>Fecha nacimiento</th><th>Borrado</th><th>Acciones</th></tr>\n";
    if (count($usuarios) == 0) {
        echo "<tr><td colspan='9'>No hay usuarios</td></tr>\n";
    }
    foreach ($usuarios as $usuario) {
        $cod = $usuario["cod_usuario"];
        $borrado = $usuario["borrado"] ? "Si" : "No";
        echo "<tr>";
        echo "<td>{$usuario["nick"]}</td>";
        echo "<td>{$usuario["nombre"]}</td>";
        echo "<td>{$usuario["nif"]}</td>";
        echo "<td>{$usuario["poblacion"]}</td>";
        echo "<td>{$usuario["provincia"]}</td>";
        echo "<td>{$usuario["cp"]}</td>";
        echo "<td>{$usuario["fecha_nacimiento"]}</td>";
        echo "<td>$borrado</td>";
        echo "<td><a href='verUsuario.php?cod=$cod'>Ver</a>";
        if ($puedeEditar) {
            echo " - <a href='modificarUsuario.php?cod=$cod'>Modificar</a>";
            if (!$usuario["borrado"]) {
                echo " - <a href='borrarUsuario.php?cod=$cod'>Borrar</a>";
            }
        }
        echo "</td>";
        echo "</tr>\n";
    }
    echo "</table>\n";
}
