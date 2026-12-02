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
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");

$bd = @mysqli_connect($servidor,$usuario,$contraseña,$basedatos);

if (!$bd || $bd->connect_errno) {
    paginaError("No se ha podido conectar");
    exit;
}

$bd->set_charset("utf8");

$sentSelect="*";
$sentFrom=" usuarios";
$sentWhere ="";
$sentOrder="nombre";

// miro si hay filtrado
if (isset($_POST["f"])) {

    $nombre = trim($_POST["nombre"]) ?? "";

    if ($nombre) {

        $nombre = mb_strtoupper($nombre);
        $sentWhere="upper(nombre) regexp '.*$nombre.*'";

    }

}

// relleno la sentancia
$sentencia = "SELECT $sentSelect".
                "FROM $sentFrom";
if ($sentWhere) {
    $sentencia.= " where $sentWhere";
}

if ($sentOrder) {
    $sentencia .= " order by $sentOrder";
}

//$consulta = mysqli_query($bd, "SELECT * FROM usuarios");
$consulta = mysqli_query($bd,$sentencia);

$filas=[];

$filas = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href='prueba-bd-abrir.php?id={$fila['id_usuario']}'>" .
                      "<img src='/imagenes/24x24/ver.png' alt='ver'>" .
                      "</a>".
                      "<a href='prueba-bd-modificar.php?id={$fila['id_usuario']}'>" .
                        "<img src='/imagenes/24x24/modificar.png' alt='modificar'>" .
                        "</a>";
    $filas[] = $fila;
}



//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo($filas); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(array $f)
{
?>

    <br><br>
    Criterios de filtrado <br>
    <form action="" method="post">
        nombre: <input type="text" name="nombre"> <br>
        <input type="submit" value="Filtrar" name="f">

    </form>
    <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach ($f as $fila) {
                    echo "<tr>";
                    echo "<td>{$fila["nombre"]}</td>";
                    echo "<td>{$fila["enlace"]}</td>";   // ← faltaba esto
                    echo "</tr>";
}
             ?>
        </tbody>
    </table>
<?php
}