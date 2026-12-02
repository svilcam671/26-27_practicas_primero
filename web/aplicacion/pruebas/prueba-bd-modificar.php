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

$datos = [
    "id_usuario" => 0,
    "nombre" => "",
    "domicilio" => "",
    "edad" => 0
];

$errores = [


];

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

$datos=$fila;

if (isset($_POST["mod"])) {
    $nombre ="";

    if (isset($_POST["nombre"])) {

        $nombre = mb_trim($_POST["nombre"]);
    }

    $datos["nombre"]=$nombre;

    // verifico que es correcto
    if ($nombre && !validaCadena($nombre, 10, $nombre)) {

        $nombre = mb_substr($nombre, 0, 10);
        $errores["nombre"] = "El nombre tiene que tener 10 caracteres como maximo";

    }

    if (!$errores) {

        $nombre=$bd->escape_string($nombre);

        $sentencia="update usuarios set ".
                    " nombre='$nombre'".
                    " where id_usuario=$id";
        $res=$bd->execute_query($sentencia);

        if (!$res) {
            $errores["general"] = "Se ha producido un error en el almcenamiento";
        }
        else {
            header("Location: prueba-bd-abrir.php?id=$id");
            exit;
        }
    }
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo($fila, $datos); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(array $fila, array $datos)
{
?>

    <br><br>
    MODIFICAR PERSONA <br>
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $datos["id_usuario"] ?>">
        nombre: <input type="text" name="nombre"> <br>
        <input type="submit" value="Modificar" name="mod">


    </form>

<?php
}