<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/Login.php");
    exit;
}

$visitas = 0;
if (isset($_COOKIE['numVisitas']) && is_string($_COOKIE['numVisitas'])) {
    $leido = filter_var($_COOKIE['numVisitas'], FILTER_VALIDATE_INT);
    if ($leido !== false && $leido > 0) {
        $visitas = $leido;
    }
}
$visitas++;

setcookie('numVisitas', (string) $visitas, [
    'expires' => time() + (365 * 24 * 60 * 60),
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Lax'
]);

$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK" => "/index.php"
    ],
    [
        "TEXTO" => "Personalizar",
        "LINK" => "index.php"
    ]
];

$colorFondo = dameColorFondo();
$colorTexto = dameColorTexto();

inicioCabecera("Index - Relacion 8");
cabecera($colorTexto, $colorFondo);
finCabecera();

inicioCuerpo("Relacion 8", $barraUbi);
cuerpo($visitas);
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

function cuerpo(int $visitas)
{
    echo "<p>Has entrado a esta página <strong>" . $visitas . "</strong> veces.</p>" . PHP_EOL;
?>
    <br>
    <h3><strong>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Delectus commodi optio eveniet reiciendis maxime!</strong></h3>
<?php
}