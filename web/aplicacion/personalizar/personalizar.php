<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK" => "/index.php"
    ],
    [
        "TEXTO" => "Personalizar",
        "LINK" => "index.php"
    ],
    [
        "TEXTO" => "Configurar colores",
        "LINK" => "personalizar.php"
    ]
];

if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/Login.php");
    exit;
}

if (!$acceso->puedePermiso(1)) {
    paginaError("No tienes permiso para acceder a esta pagina");
    exit;
}

$colorFondo = dameColorFondo();
$colorTexto = dameColorTexto();

if (isset($_POST["cambia"])) {
    if (isset($_POST['colorTexto']) && is_string($_POST['colorTexto']) && isset(COLORESTEXTO[$_POST['colorTexto']])) {
        $colorTexto = $_POST['colorTexto'];
        setcookie('colorTexto', $colorTexto, time() + 3600 * 24 * 30, '/');
    }
    if (isset($_POST['colorFondo']) && is_string($_POST['colorFondo']) && isset(COLORESFONDO[$_POST['colorFondo']])) {
        $colorFondo = $_POST['colorFondo'];
        setcookie('colorFondo', $colorFondo, time() + 3600 * 24 * 30, '/');
    }
}

inicioCabecera("Configurar colores - Relacion 8");
cabecera($colorTexto, $colorFondo);
finCabecera();

inicioCuerpo("Relacion 8", $barraUbi);
cuerpo($colorTexto, $colorFondo);
finCuerpo();

function cabecera(string $colorTexto, string $colorFondo)
{
?>
    <style>
        #documento {
            background-color: <?= $colorFondo ?>;
            color: <?= $colorTexto ?>;
        }
    </style>
<?php
}

function cuerpo(string $colorTexto, string $colorFondo)
{
?>
    <br>
    <form action="" method="post">
        <label for="colorTexto">Color de texto: </label>
        <select name="colorTexto" id="colorTexto">
            <?php
            foreach (COLORESTEXTO as $clave => $info) {
                $marcado = ($clave === $colorTexto) ? "selected" : "";
                echo "<option value='" . $clave . "' " . $marcado . ">" . $info["nombre"] . "</option>" . PHP_EOL;
            }
            ?>
        </select>

        <label for="colorFondo">Color de fondo: </label>
        <select name="colorFondo" id="colorFondo">
            <?php
            foreach (COLORESFONDO as $clave => $info) {
                $marcado = ($clave === $colorFondo) ? "selected" : "";
                echo "<option value='" . $clave . "' " . $marcado . ">" . $info["nombre"] . "</option>" . PHP_EOL;
            }
            ?>
        </select>

        <input type="submit" name="cambia" value="Aplicar cambios">
    </form>
<?php
}