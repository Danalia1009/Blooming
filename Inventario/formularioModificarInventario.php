<?php
$IDInventario = isset($_GET['IDInventario']) ? $_GET['IDInventario'] : '';

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Error de conexión: " . $conexionBaseDatos->connect_error);
}

// Escribir sentencia de consulta
$query = "SELECT IDInventario, existencias, stock_min, stock_max, fecha FROM inventario WHERE IDInventario = '$IDInventario'";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}

$DatosInventario = array(
    'IDInventario' => '',
    'existencias'  => '',
    'stock_min'    => '',
    'stock_max'    => '',
    'fecha'        => ''
);

if (mysqli_num_rows($resultadoConsulta) > 0) {
    $DatosInventario = mysqli_fetch_assoc($resultadoConsulta);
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
    <h2>Modificar Inventario</h2>
    <span class="badge-id">ID Inventario: #<?=$DatosInventario['IDInventario']?></span>
</div>

<div class="form-container-blooming">
    <form name="formInventario" id="formInventario" action="Inventario/updateInventario.php" method="POST">
        <input type="hidden" name="txtIDInventario" id="txtIDInventario" value="<?=$DatosInventario['IDInventario']?>" required />

        <div class="form-group-row">
            <div>
                <label for="txtexistencias">Existencias*</label>
                <input type="number" name="txtexistencias" id="txtexistencias" value="<?=$DatosInventario['existencias']?>" required />
            </div>
            <div>
                <label for="txtfecha">Fecha*</label>
                <input type="date" name="txtfecha" id="txtfecha" value="<?=$DatosInventario['fecha']?>" required />
            </div>
        </div>

        <div class="form-group-row">
            <div>
                <label for="txtstock_min">Stock Mínimo*</label>
                <input type="number" name="txtstock_min" id="txtstock_min" value="<?=$DatosInventario['stock_min']?>" required />
            </div>
            <div>
                <label for="txtstock_max">Stock Máximo*</label>
                <input type="number" name="txtstock_max" id="txtstock_max" value="<?=$DatosInventario['stock_max']?>" required />
            </div>
        </div>

        <div class="actions-container">
            <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar Cambios" />
            <a href="http://localhost/blooming/?accion=verInventario" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>