<?php
// Recepción de datos vía POST para Inventario
$txtexistencias  = isset($_POST['txtexistencias']) ? $_POST['txtexistencias'] : '';
$numberstock_min = isset($_POST['numberstock_min']) ? $_POST['numberstock_min'] : '';
$numberstock_max = isset($_POST['numberstock_max']) ? $_POST['numberstock_max'] : '';
$datefecha       = isset($_POST['datefecha']) ? $_POST['datefecha'] : '';

// Conexión a la base de datos
$conexionBaseDatos = @new mysqli('localhost', 'root', '', 'blooming');

$errorConexion = false;
$mensajeError = "";
$insercionExitosa = false;

if ($conexionBaseDatos->connect_error) {
    $errorConexion = true;
    $mensajeError = $conexionBaseDatos->connect_error;
} else {
    // Inserción exacta a la tabla 'inventario' respetando la estructura real de la BD
    $query = "INSERT INTO inventario (existencias, stock_min, stock_max, fecha) 
              VALUES ('$txtexistencias', '$numberstock_min', '$numberstock_max', '$datefecha')";

    $resultadoSentencia = mysqli_query($conexionBaseDatos, $query);

    if ($resultadoSentencia) {
        $insercionExitosa = true;
    } else {
        $mensajeError = mysqli_error($conexionBaseDatos);
    }
}
?>

<style>
    .card-resultado-blooming {
        background-color: #FFFFFF;
        border-radius: 16px;
        border: 1px solid var(--borde-suave);
        box-shadow: var(--sombra-tarjeta);
        max-width: 650px;
        margin: 20px auto;
        overflow: hidden;
    }

    .card-header-resultado {
        padding: 20px 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--borde-suave);
    }

    .card-header-resultado.exito {
        background-color: var(--rosa-suave);
        color: var(--rosa-viejo);
    }

    .card-header-resultado.error {
        background-color: #FDE8E8;
        color: #C62828;
    }

    .card-header-resultado h3 {
        margin: 0;
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem;
        border: none;
        padding: 0;
    }

    .tabla-resumen-blooming {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        box-shadow: none;
        border: none;
    }

    .tabla-resumen-blooming th {
        background-color: var(--verde-pastel);
        color: var(--texto-oscuro);
        font-weight: 600;
        padding: 12px 20px;
        text-align: left;
        width: 35%;
        border-bottom: 1px solid var(--borde-suave);
        border-right: 1px solid var(--borde-suave);
        font-size: 0.9rem;
    }

    .tabla-resumen-blooming td {
        padding: 12px 20px;
        border-bottom: 1px solid var(--borde-suave);
        color: var(--texto-oscuro);
        font-size: 0.95rem;
    }

    .tabla-resumen-blooming tr:last-child th,
    .tabla-resumen-blooming tr:last-child td {
        border-bottom: none;
    }

    .card-footer-resultado {
        padding: 20px;
        background-color: #FAFAFA;
        text-align: right;
        border-top: 1px solid var(--borde-suave);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-blooming-link {
        text-decoration: none;
        padding: 10px 22px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-verde {
        background-color: var(--verde-te);
        color: #FFFFFF;
        box-shadow: 0 4px 10px rgba(151, 169, 124, 0.3);
    }

    .btn-verde:hover {
        background-color: #839568;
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
            <span>🌿</span>
            <h3>¡Inventario Registrado con Éxito!</h3>
        </div>

        <table class="tabla-resumen-blooming">
            <tr>
                <th>existencias</th>
                <td><strong><?=$txtexistencias?></strong></td>
            </tr>
            <tr>
                <th>stock_min</th>
                <td><?=$numberstock_min?></td>
            </tr>
            <tr>
                <th>stock_max</th>
                <td><?=$numberstock_max?></td>
            </tr>
            <tr>
                <th>fecha</th>
                <td><?=$datefecha?></td>
            </tr>
            <tr>
                <th>Estado del Registro</th>
                <td><span style="color: var(--verde-te); font-weight: 600;">● Confirmado en Base de Datos</span></td>
            </tr>
        </table>

        <div class="card-footer-resultado">
            <a href="http://localhost/blooming/?accion=verformularioInventario" class="btn-blooming-link btn-rosa">+ Registrar Otro</a>
            <a href="http://localhost/blooming/?accion=verInventario" class="btn-blooming-link btn-verde">Ver Lista de Inventario 📋</a>
        </div>

    <?php else: ?>
        <div class="card-header-resultado error">
            <span>🥀</span>
            <h3>Error al Guardar la Información</h3>
        </div>

        <div class="box-error-sql">
            <strong>Detalle Técnico MySQL:</strong><br>
            <?=$mensajeError?>
        </div>

        <div class="card-footer-resultado">
            <a href="http://localhost/blooming/?accion=verformularioInventario" class="btn-blooming-link btn-rosa">Volver al Formulario</a>
            <a href="http://localhost/blooming/?accion=verInventario" class="btn-blooming-link btn-verde">Ir a Lista de Inventario</a>
        </div>
    <?php endif; ?>
</div>