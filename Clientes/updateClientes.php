<?php
// Recibir datos enviados del formulario
$txtIDCliente = $_POST['txtIDCliente'];
$txtnombre    = $_POST['txtnombre'];
$txtapellidos = $_POST['txtapellidos'];
$txtcorreo    = $_POST['txtcorreo'];
$txttelefono  = $_POST['txttelefono'];
$txtIDUsuario = isset($_POST['txtIDUsuario']) && $_POST['txtIDUsuario'] !== '' ? "'".$_POST['txtIDUsuario']."'" : "NULL";

// Crear la consulta de actualización
$query = "UPDATE clientes SET 
            nombre = '$txtnombre',
            apellidos = '$txtapellidos',
            correo = '$txtcorreo',
            telefono = '$txttelefono',
            IDUsuario = $txtIDUsuario
          WHERE IDCliente = '$txtIDCliente'";

// Conexión a la base de datos
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

$modificacionCorrecta = false;
if ($resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    $modificacionCorrecta = true;
}
?>

<style>
    .status-card-blooming {
        background: linear-gradient(135deg, var(--crema-fondo) 0%, var(--rosa-suave) 100%);
        border: 1px solid var(--borde-suave);
        border-radius: 20px;
        padding: 45px 30px;
        max-width: 580px;
        margin: 30px auto;
        text-align: center;
        box-shadow: 0 12px 30px rgba(200, 142, 167, 0.12);
        position: relative;
        overflow: hidden;
    }

    .status-card-blooming::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--rosa-viejo), var(--verde-te));
    }

    .badge-icon-contenedor {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px auto;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
    }

    .exito-badge {
        background-color: #FFFFFF;
        color: var(--verde-te);
        border: 2px solid var(--verde-pastel);
        font-size: 2.2rem;
    }

    .error-badge {
        background-color: #FFFFFF;
        color: #E57373;
        border: 2px solid #FDE8E8;
        font-size: 2.2rem;
    }

    .status-card-blooming h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.1rem;
        color: var(--texto-oscuro);
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .status-card-blooming p {
        color: var(--texto-suave);
        font-size: 1.05rem;
        line-height: 1.6;
        margin-bottom: 30px;
        max-width: 460px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-blooming-volver {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: var(--verde-te);
        color: #FFFFFF;
        text-decoration: none;
        padding: 13px 32px;
        border-radius: 30px;
        font-size: 0.98rem;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 6px 18px rgba(151, 169, 124, 0.35);
    }

    .btn-blooming-volver:hover {
        background-color: #839568;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(151, 169, 124, 0.45);
        color: #FFFFFF;
    }
</style>

<div class="status-card-blooming">
    <?php if ($modificacionCorrecta): ?>
        <div class="badge-icon-contenedor exito-badge">✿</div>
        <h2>¡Cliente Actualizado!</h2>
        <p>Los datos se han guardado correctamente en tu jardín administrativo de <strong>Blooming</strong>.</p>
    <?php else: ?>
        <div class="badge-icon-contenedor error-badge">✕</div>
        <h2>Ocurrió un Inconveniente</h2>
        <p>No se pudo guardar la información del cliente. Por favor verifica los datos e inténtalo de nuevo.</p>
    <?php endif; ?>

    <a href="http://localhost/blooming/?accion=verClientes" class="btn-blooming-volver">
        ← Volver a la Lista de Clientes
    </a>
</div>