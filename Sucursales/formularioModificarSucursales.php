<?php
$IDSucursal = isset($_GET['IDSucursal']) ? $_GET['IDSucursal'] : '';

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Error de conexión: " . $conexionBaseDatos->connect_error);
}

// Escribir mi sentencia de consulta
$query = "SELECT IDSucursal, nombre, telefono, ciudad, direccion, estado FROM sucursales WHERE IDSucursal = '$IDSucursal'";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}

$DatosSucursales = array(
    'IDSucursal' => '',
    'nombre'     => '',
    'telefono'   => '',
    'ciudad'     => '',
    'direccion'  => '',
    'estado'     => ''
);

if (mysqli_num_rows($resultadoConsulta) > 0) {
    $DatosSucursales = mysqli_fetch_assoc($resultadoConsulta);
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
    <h2>Modificar Sucursal</h2>
    <span class="badge-id">ID Sucursal: #<?=$DatosSucursales['IDSucursal']?></span>
</div>

<div class="form-container-blooming">
    <form name="formSucursales" id="formSucursales" action="Sucursales/updateSucursales.php" method="POST">
        <input type="hidden" name="txtIDSucursal" id="txtIDSucursal" value="<?=$DatosSucursales['IDSucursal']?>" required />

        <div class="form-group-row">
            <div>
                <label for="txtnombre">Nombre de Sucursal*</label>
                <input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosSucursales['nombre']?>" required />
            </div>
            <div>
                <label for="txttelefono">Teléfono*</label>
                <input type="text" name="txttelefono" id="txttelefono" value="<?=$DatosSucursales['telefono']?>" required />
            </div>
        </div>

        <div>
            <label for="txtdireccion">Dirección*</label>
            <input type="text" name="txtdireccion" id="txtdireccion" value="<?=$DatosSucursales['direccion']?>" required />
        </div>

        <div class="form-group-row">
            <div>
                <label for="txtciudad">Ciudad*</label>
                <input type="text" name="txtciudad" id="txtciudad" value="<?=$DatosSucursales['ciudad']?>" required />
            </div>
            <div>
                <label for="txtestado">Estado*</label>
                <input type="text" name="txtestado" id="txtestado" value="<?=$DatosSucursales['estado']?>" required />
            </div>
        </div>

        <div class="actions-container">
            <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar Cambios" />
            <a href="http://localhost/blooming/?accion=verSucursales" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>