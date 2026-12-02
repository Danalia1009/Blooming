<?php
$IDCliente = $_GET['IDCliente'];

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

// Verificar si hay error en la conexión
if ($conexionBaseDatos->connect_error) {
    die(" conexion fallida T.T ");
}

// Sentencia SQL de eliminación
$query = "DELETE FROM clientes WHERE IDCliente = '$IDCliente'";

if ($resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
?>
    <h2>Cliente ELIMINADO :D</h2>
    <a href="http://localhost/blooming/?accion=verClientes"> Lista clientes </a>
<?php
} else {
?>
    <h2>Hubo un error al eliminar T.T </h2>
    <a href="http://localhost/blooming/?accion=verClientes"> Lista clientes </a>
<?php
}
?>