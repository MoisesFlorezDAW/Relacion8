<?php

function paginaError($mensaje)
{
    header("HTTP/1.0 403 $mensaje");
    inicioCabecera("PRACTICA");
    finCabecera();
    inicioCuerpo("ERROR");
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";

    finCuerpo();
}

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width; initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}

function inicioCuerpo($cabecera, array $barraUbi = [])
{
    global $acceso;

?>

    <body>
        <div id="documento">

            <header>
                <span id="logo"><a href="/"><img src="../../imagenes/PHP-logo.svg.webp" width="80px"></a></span>
                <span id="titulo"><?php echo $cabecera; ?></span>
            </header>

            <div id="barraLogin" style="background-color: white; color: black;">
                <?php
                if ($acceso->hayUsuario()) {
                    echo "Sesion iniciada como: " .  $acceso->getNombre() . " - <a href='/aplicacion/acceso/loggout.php'>Cerrar sesion</a>";
                } else {
                    echo "Sin usuario - <a href='/aplicacion/acceso/Login.php'>Iniciar sesion</a>";
                }
                ?>
            </div>
            <div id="barraMenu" style="background-color: white;">
                <ul>
                    <li><a href="/index.php">Inicio</a></li>
                    <?php if ($acceso->hayUsuario()) { ?>
                        <li><a href="/aplicacion/personalizar/index.php">Personalizar</a></li>
                        <li><a href="/aplicacion/texto/verTextos.php">Textos</a></li>
                    <?php } ?>
                    <?php if ($acceso->puedePermiso(1)) { ?>
                        <li><a href="/aplicacion/personalizar/personalizar.php">Configurar colores</a></li>
                    <?php } ?>
                    <?php if ($acceso->puedePermiso(2)) { ?>
    <li><a href="/aplicacion/usuarios/index.php">Usuarios</a></li>
<?php } ?>
                </ul>
            </div>



            <div id="barraUbicacion">
                <?php
                if (isset($barraUbi)) {
                    $primero = true;
                    foreach ($barraUbi as $elemento) {
                        if (isset($elemento["TEXTO"])) {
                            if (!$primero)
                                echo " >> ";
                            if (isset($elemento["LINK"]) && $elemento["LINK"])
                                echo " <a href=\"{$elemento["LINK"]}\" >";

                            echo $elemento["TEXTO"];

                            if (isset($elemento["LINK"]) && $elemento["LINK"])
                                echo " </a>";

                            $primero = false;
                        }
                    }
                }
                ?>
            </div>

            <div>
            <?php
        }

        function finCuerpo()
        {
            ?>
                <br />
                <br />
            </div>
            <footer>
                <hr width="90%" />
                <div>
                    &copy; Copyright by Moises 2026 - 2027
                </div>
            </footer>
        </div>
    </body>

    </html>
<?php
        }
