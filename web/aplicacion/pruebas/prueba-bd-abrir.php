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
        "TEXTO"=> "Ver persona",
        "ADICIONAL" => " >> "
    ],
];

mysqli_report(MYSQLI_REPORT_OFF);

$usuario=getenv("MYSQL_USER");
$contraseña=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");

$bd = @mysqli_connect($servidor,$usuario,$contraseña,$basedatos);

if (!$bd || $bd->connect_errno) {
    paginaError("No se ha podido conectar");
    exit;
}

$bd->set_charset("utf8");

$id=intval($_GET["id"])??-1;
if ($id == -1) {
    paginaError("No se ha indicado la persona");
    exit;
}
// verifico que existe la persona
$sentencia="select * from usuarios where id_usuario = $id";
$consulta = mysqli_query($bd,$sentencia);
if (!$consulta) {
    paginaError("Se ha producido un error en base de datos");
    exit;
}
// obtener la fila
$fila = $consulta->fetch_assoc();
if (!$fila) {
    paginaError("No se encuentra la persona");
    exit;
}


//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo($fila); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(array $fila)
{
?>

    <br><br>
    PERSONA: <br>
    NOMBRE: <?= htmlspecialchars($fila["nombre"]) ?>

<?php
}