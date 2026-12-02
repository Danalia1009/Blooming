<?php
// Conexión a la base de datos MySQL
$conexionBaseDatos = @new mysqli('localhost', 'root', '', 'blooming');

// Variable para controlar el estado de la conexión
$errorConexion = false;
$mensajeConexion = "";

if ($conexionBaseDatos->connect_error) {
    $errorConexion = true;
    $mensajeConexion = "Error de conexión: " . $conexionBaseDatos->connect_error;
}

$ListaVentas = array();

if (!$errorConexion) {
    // Consulta SQL para obtener las ventas registradas
    $query = "SELECT IDVenta, IDEmpleado, IDProducto, cantidad_articulo, subtotal, IVA, total, fecha_venta, fecha_cancelacion, estado FROM ventas";
    $resultadoConsulta = mysqli_query($conexionBaseDatos, $query);

    if ($resultadoConsulta && mysqli_num_rows($resultadoConsulta) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultadoConsulta)) {
            $ListaVentas[] = array(
                'IDVenta'           => $renglon['IDVenta'],
                'IDEmpleado'        => $renglon['IDEmpleado'],
                'IDProducto'        => $renglon['IDProducto'],
                'cantidad_articulo' => $renglon['cantidad_articulo'],
                'subtotal'          => $renglon['subtotal'],
                'IVA'               => $renglon['IVA'],
                'total'             => $renglon['total'],
                'fecha_venta'       => $renglon['fecha_venta'],
                'fecha_cancelacion' => $renglon['fecha_cancelacion'],
                'estado'            => $renglon['estado']
            );
        }
    }
}
?>

<style>
    .header-tabla-contenedor {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .badge-exito {
        background-color: #E8F5E9;
        color: #2E7D32;
        border: 1px solid #C8E6C9;
    }

    .badge-error {
        background-color: #FFEBEE;
        color: #C62828;
        border: 1px solid #FFCDD2;
    }

    .tabla-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .tabla-blooming {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background-color: #FFFFFF;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--borde-suave);
        box-shadow: var(--sombra-tarjeta);
        margin-top: 15px;
    }

    .tabla-blooming th {
        background-color: var(--verde-pastel);
        color: var(--texto-oscuro);
        font-weight: 600;
        padding: 14px 14px;
        text-align: left;
        border-bottom: 2px solid var(--borde-suave);
        border-right: 1px solid #C1D5AA;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .tabla-blooming th:last-child {
        border-right: none;
    }

    .tabla-blooming td {
        padding: 14px 14px;
        border-bottom: 1px solid var(--borde-suave);
        border-right: 1px solid #F0EAE5;
        color: var(--texto-oscuro);
        font-size: 0.9rem;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-blooming td:last-child {
        border-right: none;
    }

    .tabla-blooming tr:nth-child(even) td {
        background-color: #FCFBF9;
    }

    .tabla-blooming tr:hover td {
        background-color: #FAF5F8;
    }

    /* Botones Rosas Decorados e Interactivos */
    .btn-floral-accion {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 22px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        text-decoration: none;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .btn-floral-accion::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.55), transparent);
        transition: left 0.5s ease;
    }

    .btn-floral-accion:hover::after {
        left: 100%;
    }

    .btn-floral-accion .icono-petalo {
        display: inline-block;
        transition: transform 0.35s ease;
    }

    .btn-floral-accion:hover .icono-petalo {
        transform: rotate(35deg) scale(1.2);
    }

    .btn-rosa-modificar {
        background: linear-gradient(135deg, #FCEBF3 0%, var(--rosa-suave) 100%);
        color: #A86482;
        border: 1.5px solid #E5B8CC;
        box-shadow: 0 3px 10px rgba(200, 142, 167, 0.16);
    }

    .btn-rosa-modificar:hover {
        background: linear-gradient(135deg, var(--rosa-viejo) 0%, #D99BB5 100%);
        color: #FFFFFF;
        border-color: var(--rosa-viejo);
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 6px 16px rgba(200, 142, 167, 0.38);
    }

    .btn-rosa-eliminar {
        background: linear-gradient(135deg, #FFF0F3 0%, #FAD6DF 100%);
        color: #C45C74;
        border: 1.5px solid #F2B3C2;
        box-shadow: 0 3px 10px rgba(217, 114, 138, 0.16);
    }

    .btn-rosa-eliminar:hover {
        background: linear-gradient(135deg, #D9728A 0%, #E88B9F 100%);
        color: #FFFFFF;
        border-color: #D9728A;
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 6px 16px rgba(217, 114, 138, 0.38);
    }

    .tabla-vacia {
        text-align: center;
        padding: 30px;
        color: var(--texto-suave);
        font-style: italic;
    }
</style>

<div class="header-tabla-contenedor">
    <h2>Registro de Ventas</h2>
    <?php if (!$errorConexion): ?>
        <span class="badge-status badge-exito">● Conexión Exitosa</span>
    <?php else: ?>
        <span class="badge-status badge-error">● Error de Conexión</span>
    <?php endif; ?>
</div>

<?php if ($errorConexion): ?>
    <div class="badge-status badge-error" style="width: 100%; padding: 14px; margin-bottom: 15px;">
        <?=$mensajeConexion?>
    </div>
<?php else: ?>
    <div class="tabla-responsive">
        <table class="tabla-blooming">
            <thead>
                <tr>
                    <th>IDVenta</th>
                    <th>IDEmpleado</th>
                    <th>IDProducto</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>IVA</th>
                    <th>Total</th>
                    <th>Fecha Venta</th>
                    <th>Fecha Cancelación</th>
                    <th>Estado</th>
                    <th colspan="2" style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ListaVentas)): ?>
                    <?php foreach ($ListaVentas as $renglon): ?>
                        <tr>
                            <td><strong>#<?=$renglon['IDVenta']?></strong></td>
                            <td><?=$renglon['IDEmpleado']?></td>
                            <td><?=$renglon['IDProducto']?></td>
                            <td><?=$renglon['cantidad_articulo']?></td>
                            <td>$<?=number_format((float)$renglon['subtotal'], 2)?></td>
                            <td>$<?=number_format((float)$renglon['IVA'], 2)?></td>
                            <td><strong>$<?=number_format((float)$renglon['total'], 2)?></strong></td>
                            <td><?=$renglon['fecha_venta']?></td>
                            <td><?=$renglon['fecha_cancelacion'] ? $renglon['fecha_cancelacion'] : '—'?></td>
                            <td><?=$renglon['estado']?></td>
                            <td style="text-align: center;">
                                <a href="http://localhost/blooming/?accion=modificarVentas&IDVenta=<?=$renglon['IDVenta']?>" class="btn-floral-accion btn-rosa-modificar">
                                    <span class="icono-petalo">🌸</span> MODIFICAR
                                </a>
                            </td>
                            <td style="text-align: center;">
                                <a href="http://localhost/blooming/?accion=eliminarVentas&IDVenta=<?=$renglon['IDVenta']?>" class="btn-floral-accion btn-rosa-eliminar">
                                    <span class="icono-petalo">🥀</span> ELIMINAR
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="tabla-vacia">No hay ventas registradas en la base de datos.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>