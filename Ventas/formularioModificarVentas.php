<?php
$IDVenta = isset($_GET['IDVenta']) ? $_GET['IDVenta'] : '';

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Error de conexión: " . $conexionBaseDatos->connect_error);
}

// Escribir sentencia de consulta
$query = "SELECT IDVenta, IDEmpleado, IDProducto, cantidad_articulo, subtotal, IVA, total, fecha_venta, fecha_cancelacion, estado FROM ventas WHERE IDVenta = '$IDVenta'";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}

$DatosVenta = array(
    'IDVenta'           => '',
    'IDEmpleado'        => '',
    'IDProducto'        => '',
    'cantidad_articulo' => '',
    'subtotal'          => '',
    'IVA'               => '',
    'total'             => '',
    'fecha_venta'       => '',
    'fecha_cancelacion' => '',
    'estado'            => ''
);

if (mysqli_num_rows($resultadoConsulta) > 0) {
    $DatosVenta = mysqli_fetch_assoc($resultadoConsulta);
}
?>

<style>
    .form-header-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, var(--rosa-suave) 0%, #FFFFFF 100%);
        padding: 20px 25px;
        border-radius: 12px;
        border: 1px solid var(--borde-suave);
        margin-bottom: 25px;
    }

    .form-header-card h2 {
        margin-bottom: 0;
        border-bottom: none;
        padding-bottom: 0;
    }

    .badge-id {
        background-color: var(--rosa-viejo);
        color: #FFFFFF;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .form-container-blooming {
        max-width: 650px;
    }

    .form-group-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .form-group-triple {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 15px;
    }

    .actions-container {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-top: 10px;
    }

    .btn-cancelar {
        background-color: transparent;
        color: var(--texto-suave);
        border: 1px solid var(--borde-suave);
        padding: 11px 24px;
        border-radius: 25px;
        font-size: 0.95rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-cancelar:hover {
        background-color: var(--rosa-suave);
        color: var(--rosa-viejo);
    }
</style>

<div class="form-header-card">
    <h2>Modificar Venta</h2>
    <span class="badge-id">ID Venta: #<?=$DatosVenta['IDVenta']?></span>
</div>

<div class="form-container-blooming">
    <form name="formVentas" id="formVentas" action="http://localhost/blooming/?accion=actualizarVentas" method="POST">
        <input type="hidden" name="txtIDVenta" id="txtIDVenta" value="<?=$DatosVenta['IDVenta']?>" required />

        <div class="form-group-triple">
            <div>
                <label for="txtIDEmpleado">ID Empleado*</label>
                <input type="text" name="txtIDEmpleado" id="txtIDEmpleado" value="<?=$DatosVenta['IDEmpleado']?>" required />
            </div>
            <div>
                <label for="txtIDProducto">ID Producto*</label>
                <input type="text" name="txtIDProducto" id="txtIDProducto" value="<?=$DatosVenta['IDProducto']?>" required />
            </div>
            <div>
                <label for="txtcantidad_articulo">Cantidad*</label>
                <input type="text" name="txtcantidad_articulo" id="txtcantidad_articulo" value="<?=$DatosVenta['cantidad_articulo']?>" required />
            </div>
        </div>

        <div class="form-group-triple">
            <div>
                <label for="txtsubtotal">Subtotal*</label>
                <input type="text" name="txtsubtotal" id="txtsubtotal" value="<?=$DatosVenta['subtotal']?>" required />
            </div>
            <div>
                <label for="txtIVA">IVA*</label>
                <input type="text" name="txtIVA" id="txtIVA" value="<?=$DatosVenta['IVA']?>" required />
            </div>
            <div>
                <label for="txttotal">Total*</label>
                <input type="text" name="txttotal" id="txttotal" value="<?=$DatosVenta['total']?>" required />
            </div>
        </div>

        <div class="form-group-row">
            <div>
                <label for="txtfecha_venta">Fecha Venta*</label>
                <input type="date" name="txtfecha_venta" id="txtfecha_venta" value="<?=$DatosVenta['fecha_venta']?>" required />
            </div>
            <div>
                <label for="txtfecha_cancelacion">Fecha Cancelación</label>
                <input type="date" name="txtfecha_cancelacion" id="txtfecha_cancelacion" value="<?=$DatosVenta['fecha_cancelacion']?>" />
            </div>
        </div>

        <div>
            <label for="txtestado">Estado de la Venta*</label>
            <input type="text" name="txtestado" id="txtestado" value="<?=$DatosVenta['estado']?>" required />
        </div>

        <div class="actions-container">
            <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar Cambios" />
            <a href="http://localhost/blooming/?accion=verVentas" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>