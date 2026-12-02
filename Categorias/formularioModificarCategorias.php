<?php
$IDCategoria = isset($_GET['IDCategoria']) ? $_GET['IDCategoria'] : '';

// CREAR LA CONEXION CON LA BASE DE DATOS
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Error de conexión: " . $conexionBaseDatos->connect_error);
}

// Sentencia SQL de consulta
$query = "SELECT IDCategoria, nombre, descripcion FROM categorias WHERE IDCategoria = '$IDCategoria'";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}

$DatosCategorias = array(
    'IDCategoria' => '',
    'nombre'      => '',
    'descripcion' => ''
);

if (mysqli_num_rows($resultadoConsulta) > 0) {
    $DatosCategorias = mysqli_fetch_assoc($resultadoConsulta);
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
    <h2>Modificar Categoría</h2>
    <span class="badge-id">ID Categoría: #<?=$DatosCategorias['IDCategoria']?></span>
</div>

<div class="form-container-blooming">
    <form name="formCategorias" id="formCategorias" action="http://localhost/blooming/?accion=actualizarCategorias" method="POST">
        <input type="hidden" name="txtIDCategoria" id="txtIDCategoria" value="<?=$DatosCategorias['IDCategoria']?>" required />

        <div>
            <label for="txtnombre">Nombre de Categoría*</label>
            <input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosCategorias['nombre']?>" required />
        </div>

        <div>
            <label for="txtdescripcion">Descripción*</label>
            <input type="text" name="txtdescripcion" id="txtdescripcion" value="<?=$DatosCategorias['descripcion']?>" required />
        </div>

        <div class="actions-container">
            <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar Cambios" />
            <a href="http://localhost/blooming/?accion=verCategorias" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>