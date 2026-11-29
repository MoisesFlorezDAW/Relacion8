<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK" => "/index.php"
    ],
    [
        "TEXTO" => "Inicio de sesion",
        "LINK" => "Login.php"
    ]
];

// Se comprueba nick y contraseña en la ACL si son válidos, Acceso guarda el usuario en sesión
$error = "";
if (isset($_POST["login"])) {
    $nick = isset($_POST["usuario"]) && is_string($_POST["usuario"]) ? mb_trim($_POST["usuario"]) : "";
    $contrasenia = isset($_POST["contrasenia"]) && is_string($_POST["contrasenia"]) ? $_POST["contrasenia"] : "";
    if ($acl->esValido($nick, $contrasenia)) {
        $cod = $acl->getCodUsuario($nick);
        $acceso->registrarUsuario($nick, $acl->getNombre($cod), $acl->getPermisos($cod));
        header("Location: /index.php");
        exit;
    }
    $error = "Usuario o contraseña incorrectos";
}

inicioCabecera("Login - Relacion 8");
cabecera();
finCabecera();

inicioCuerpo("Relacion 8", $barraUbi);
cuerpo($error);
finCuerpo();

function cabecera() {}

function cuerpo(string $error)
{
?>
    <br>
    <form action="" method="post">
        <label for="usuario">Usuario: </label>
        <input type="text" name="usuario" id="usuario"><br>
        <label for="contrasenia">Contraseña: </label>
        <input type="password" name="contrasenia" id="contrasenia"><br>
        <?php
        if ($error != "") {
            echo "<div class='error'>" . $error . "</div>" . PHP_EOL;
        }
        ?>
        <br>
        <input type="submit" name="login" value="Login">
    </form>
<?php
}