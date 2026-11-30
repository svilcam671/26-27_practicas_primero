<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$barra=[
    [
        "TEXTO"=> "Inicio",
        "ENLACE"=> "/index.php",
        "ADICIONAL" => " >> "
        ],
        [
        "TEXTO"=> "pruebas",
        "ADICIONAL" => " >> "
    ],
];

mysqli_report(MYSQLI_REPORT_OFF);

$usuario=getenv("MYSQL_USER");
$contraseña=getenv("MYSQL_PASSWORD");
$servidor="localhost:3307";
$basedatos=getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor,$usuario,$contraseña,$basedatos);

if ($bd->connect_errno) {
    paginaError("No se ha podido conectar");
    exit;
}

$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "SELECT * FROM personas");
//$fila = mysqli_fetch_all();

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo()
{
?>

<?php
}