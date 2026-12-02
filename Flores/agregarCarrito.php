<?php
// Recibir datos POST de la flor seleccionada
$IDFlor   = isset($_POST['IDFlor']) ? $_POST['IDFlor'] : 0;
$nombre   = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$precio   = isset($_POST['precio']) ? floatval($_POST['precio']) : 0.0;
$cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;

if ($IDFlor > 0 && $cantidad > 0) {
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array();
    }

    // Si la flor ya está en el carrito, se acumula la cantidad
    if (isset($_SESSION['carrito'][$IDFlor])) {
        $_SESSION['carrito'][$IDFlor]['cantidad'] += $cantidad;
    } else {
        $_SESSION['carrito'][$IDFlor] = array(
            'IDFlor'   => $IDFlor,
            'nombre'   => $nombre,
            'precio'   => $precio,
            'cantidad' => $cantidad
        );
    }
}

// Redirección por JavaScript para evitar el error "headers already sent"
echo "<script>window.location.href='http://localhost/blooming/?accion=verCarrito';</script>";
exit();
?>