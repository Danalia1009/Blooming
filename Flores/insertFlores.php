<?php
$txtnombre              = isset($_POST['txtnombre']) ? $_POST['txtnombre'] : '';
$txtdescripcion         = isset($_POST['txtdescripcion']) ? $_POST['txtdescripcion'] : '';
$txtcolor               = isset($_POST['txtcolor']) ? $_POST['txtcolor'] : '';
$decimalprecio_unitario = isset($_POST['decimalprecio_unitario']) ? $_POST['decimalprecio_unitario'] : '';
$txtestado              = isset($_POST['txtestado']) ? $_POST['txtestado'] : '';
$txtIDColor             = isset($_POST['txtIDColor']) ? $_POST['txtIDColor'] : '';

$conexionBaseDatos = @new mysqli('localhost', 'root', '', 'blooming');

$errorConexion = false;
$mensajeError = "";
$insercionExitosa = false;

if ($conexionBaseDatos->connect_error) {
    $errorConexion = true;
    $mensajeError = $conexionBaseDatos->connect_error;
} else {
    $query = "INSERT INTO flores (nombre, descripcion, color, precio_unitario, estado, IDColor) 
              VALUES ('$txtnombre', '$txtdescripcion', '$txtcolor', '$decimalprecio_unitario', '$txtestado', '$txtIDColor')";

    $resultadoSentencia = mysqli_query($conexionBaseDatos, $query);

    if ($resultadoSentencia) {
        $insercionExitosa = true;
    } else {
        $mensajeError = mysqli_error($conexionBaseDatos);
    }
}
?>

<style>
    :root {
        --rosa-viejo: #C88EA7;
        --rosa-suave: #FADCE6;
        --verde-te: #839568;
        --verde-pastel: #D8E2DC;
        --crema-bg: #FCFBF7;
        --texto-oscuro: #4A403A;
        --borde-suave: #EADBC8;
        --sombra-tarjeta: 0 10px 25px rgba(200, 142, 167, 0.15);
    }

    .card-resultado-blooming {
        background-color: #FFFFFF;
        border-radius: 20px;
        border: 1px solid var(--borde-suave);
        box-shadow: var(--sombra-tarjeta);
        max-width: 650px;
        margin: 30px auto;
        overflow: hidden;
    }

    .card-header-resultado {
        padding: 22px 28px;
        display: flex;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid var(--borde-suave);
    }

    .card-header-resultado.exito {
        background: linear-gradient(135deg, var(--rosa-suave) 0%, #FFF0F5 100%);
        color: var(--rosa-viejo);
    }

    .card-header-resultado.error {
        background-color: #FDE8E8;
        color: #C62828;
    }

    .card-header-resultado h3 {
        margin: 0;
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
    }

    .tabla-resumen-blooming {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-resumen-blooming th {
        background-color: var(--verde-pastel);
        color: var(--texto-oscuro);
        font-weight: 600;
        padding: 14px 22px;
        text-align: left;
        width: 35%;
        border-bottom: 1px solid var(--borde-suave);
        border-right: 1px solid var(--borde-suave);
        font-size: 0.9rem;
    }

    .tabla-resumen-blooming td {
        padding: 14px 22px;
        border-bottom: 1px solid var(--borde-suave);
        color: var(--texto-oscuro);
        font-size: 0.95rem;
    }

    .tabla-resumen-blooming tr:nth-child(even) td {
        background-color: var(--crema-bg);
    }

    .tabla-resumen-blooming tr:last-child th,
    .tabla-resumen-blooming tr:last-child td {
        border-bottom: none;
    }

    .card-footer-resultado {
        padding: 20px 25px;
        background-color: var(--crema-bg);
        border-top: 1px solid var(--borde-suave);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-blooming-link {
        text-decoration: none;
        padding: 10px 22px;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-verde {
        background-color: var(--verde-te);
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(131, 149, 104, 0.3);
    }

    .btn-verde:hover {
        background-color: #6e7e56;
        transform: translateY(-2px);
    }

    .btn-rosa {
        background-color: var(--rosa-suave);
        color: var(--rosa-viejo);
        border: 1px solid #E8C5D5;
    }

    .btn-rosa:hover {
        background-color: var(--rosa-viejo);
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    .box-error-sql {
        padding: 20px;
        background-color: #FFF5F5;
        color: #C62828;
        font-family: monospace;
        font-size: 0.88rem;
        border-bottom: 1px solid #FFCDD2;
        white-space: pre-wrap;
        word-break: break-all;
    }
</style>

<div class="card-resultado-blooming">
    <?php if ($insercionExitosa): ?>
        <div class="card-header-resultado exito">
            <span style="font-size: 1.5rem;">🌷</span>
            <h3>¡Flor Registrada con Éxito!</h3>
        </div>

        <table class="tabla-resumen-blooming">
            <tr>
                <th>Nombre</th>
                <td><strong><?=$txtnombre?></strong></td>
            </tr>
            <tr>
                <th>Descripción</th>
                <td><?=$txtdescripcion?></td>
            </tr>
            <tr>
                <th>Color</th>
                <td><?=$txtcolor?></td>
            </tr>
            <tr>
                <th>Precio Unitario</th>
                <td>$<?=number_format((float)$decimalprecio_unitario, 2)?></td>
            </tr>
            <tr>
                <th>Estado</th>
                <td><?=$txtestado?></td>
            </tr>
            <tr>
                <th>ID Color</th>
                <td><?=$txtIDColor?></td>
            </tr>
            <tr>
                <th>Estado del Registro</th>
                <td><span style="color: var(--verde-te); font-weight: 600;">● Confirmado en Base de Datos</span></td>
            </tr>
        </table>

        <div class="card-footer-resultado">
            <a href="http://localhost/blooming/?accion=verformularioFlores" class="btn-blooming-link btn-rosa">+ Registrar Otra</a>
            <a href="http://localhost/blooming/?accion=verFlores" class="btn-blooming-link btn-verde">Ver Lista de Flores 📋</a>
        </div>

    <?php else: ?>
        <div class="card-header-resultado error">
            <span style="font-size: 1.5rem;">🥀</span>
            <h3>Error al Guardar la Información</h3>
        </div>

        <div class="box-error-sql">
            <strong>Detalle Técnico MySQL:</strong><br>
            <?=$mensajeError?>
        </div>

        <div class="card-footer-resultado">
            <a href="http://localhost/blooming/?accion=verformularioFlores" class="btn-blooming-link btn-rosa">Volver al Formulario</a>
            <a href="http://localhost/blooming/?accion=verFlores" class="btn-blooming-link btn-verde">Ir a Lista de Flores</a>
        </div>
    <?php endif; ?>
</div>