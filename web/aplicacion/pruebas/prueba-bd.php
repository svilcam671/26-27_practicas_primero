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

$consulta = mysqli_query($bd, "SELECT * FROM usuarios");

$filas=[];

$filas = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href='abrir.php?id={$fila['id_persona']}'>" .
                      "<img src='/imagenes/24x24/ver.png' alt='ver'>" .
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
    <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($f as $fila) {

                    echo "<tr>";
                    echo "<td>{$fila["nombre"]}</td>";
                    echo "</tr>";

                }
             ?>
        </tbody>
    </table>
<?php
}