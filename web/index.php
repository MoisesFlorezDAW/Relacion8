<?php
include_once(dirname(__FILE__) . "/cabecera.php");
//controlador

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION");
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo()
{
?>
<h1>Pagina principal de la aplicacion...</h1>
<h3>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Aliquid atque sed autem excepturi sit. Temporibus tenetur nulla rem iste sunt? Omnis cumque nam qui modi id, sint sunt fuga reprehenderit.</h3>
<?php
}
