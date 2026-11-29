<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK" => "/index.php"
    ],
    [
        "TEXTO" => "Crear textos",
        "LINK" => "verTextos.php"
    ]
];
// Solo usuarios validados
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/Login.php");
    exit;
}

// Al inicio se recogen los textos guardados en la sesión
$textos = isset($_SESSION['textos']) && is_array($_SESSION['textos']) ? $_SESSION['textos'] : [];

// Al registrar un texto se añade al array y se actualiza la sesión
if (isset($_POST["registrar"])) {
    $textoRecibido = isset($_POST["texto"]) && is_string($_POST["texto"]) ? mb_trim($_POST["texto"]) : "";
    if ($textoRecibido != "") {
        $textos[] = new RegistroTexto($textoRecibido);
        $_SESSION['textos'] = $textos;
    }
}

// Limpiar vacía solo los textos de la sesión, sin destruir el resto de la sesión
if (isset($_POST["limpiar"])) {
    $textos = [];
    $_SESSION['textos'] = $textos;
}

inicioCabecera("Textos - Relacion 8");
cabecera();
finCabecera();

inicioCuerpo("Relacion 8", $barraUbi);
cuerpo($textos);
finCuerpo();

function cabecera() {}

function cuerpo(array $textos)
{
?>
    <br>
    <form action="" method="post">
        <input type="text" name="texto" id="texto">
        <input type="submit" name="registrar" value="Registrar">
        <input type="submit" name="limpiar" value="Limpiar">
        <br>
        <textarea id="textos" cols="45" rows="6" readonly><?php
            foreach ($textos as $registro) {
                echo $registro . PHP_EOL;
            }
        ?></textarea>
    </form>
<?php
}