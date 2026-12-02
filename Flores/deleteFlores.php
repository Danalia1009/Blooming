<?php
$IDFlor = $_GET['IDFlor'];

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

// Verificar si hay error en la conexión
if ($conexionBaseDatos->connect_error) {
    die(" conexion fallida T.T ");
}

// Sentencia SQL de eliminación
$query = "DELETE FROM flores WHERE IDFlor = '$IDFlor'";

if ($resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
?>
    <h2>Flor ELIMINADA :D</h2>
    <a href="http://localhost/blooming/?accion=verFlores"> Lista flores </a>
<?php
} else {
?>
    <h2>Hubo un error al eliminar T.T </h2>
    <a href="http://localhost/blooming/?accion=verFlores"> Lista flores </a>
<?php
}
?>