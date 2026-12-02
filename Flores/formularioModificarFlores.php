<?php
$IDFlor = isset($_GET['IDFlor']) ? $_GET['IDFlor'] : '';

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Error de conexión: " . $conexionBaseDatos->connect_error);
}

// Escribir la sentencia SQL de consulta
$query = "SELECT IDFlor, nombre, descripcion, color, precio_unitario, estado, IDColor FROM flores WHERE IDFlor = '$IDFlor'";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}

$DatosFlores = array(
    'IDFlor'          => '',
    'nombre'          => '',
    'descripcion'     => '',
    'color'           => '',
    'precio_unitario' => '',
    'estado'          => '',
    'IDColor'         => ''
);

if (mysqli_num_rows($resultadoConsulta) > 0) {
    $DatosFlores = mysqli_fetch_assoc($resultadoConsulta);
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
    <h2>Modificar Flor</h2>
    <span class="badge-id">ID Flor: #<?=$DatosFlores['IDFlor']?></span>
</div>

<div class="form-container-blooming">
    <form name="formFlores" id="formFlores" action="Flores/updateFlores.php" method="POST">
        <input type="hidden" name="txtIDFlor" id="txtIDFlor" value="<?=$DatosFlores['IDFlor']?>" required />

        <div class="form-group-row">
            <div>
                <label for="txtnombre">Nombre*</label>
                <input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosFlores['nombre']?>" required />
            </div>
            <div>
                <label for="txtprecio_unitario">Precio Unitario*</label>
                <input type="text" name="txtprecio_unitario" id="txtprecio_unitario" value="<?=$DatosFlores['precio_unitario']?>" required />
            </div>
        </div>

        <div>
            <label for="txtdescripcion">Descripción*</label>
            <input type="text" name="txtdescripcion" id="txtdescripcion" value="<?=$DatosFlores['descripcion']?>" required />
        </div>

        <div class="form-group-row">
            <div>
                <label for="txtcolor">Color</label>
                <input type="text" name="txtcolor" id="txtcolor" value="<?=$DatosFlores['color']?>" />
            </div>
            <div>
                <label for="txtestado">Estado*</label>
                <input type="text" name="txtestado" id="txtestado" value="<?=$DatosFlores['estado']?>" required />
            </div>
        </div>

        <div>
            <label for="txtIDColor">ID Color Asignado</label>
            <input type="text" name="txtIDColor" id="txtIDColor" value="<?=$DatosFlores['IDColor']?>" placeholder="Opcional" />
        </div>

        <div class="actions-container">
            <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar Cambios" />
            <a href="http://localhost/blooming/?accion=verFlores" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>