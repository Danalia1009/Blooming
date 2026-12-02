<?php
$IDCliente = isset($_GET['IDCliente']) ? $_GET['IDCliente'] : '';

// Conexión a la base de datos
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Error de conexión: " . $conexionBaseDatos->connect_error);
}

// Sentencia SQL de consulta
$query = "SELECT IDCliente, nombre, apellidos, correo, telefono, IDUsuario FROM clientes WHERE IDCliente = '$IDCliente'";
$resultadoConsulta = mysqli_query($conexionBaseDatos, $query);

$DatosClientes = array(
    'IDCliente' => '',
    'nombre'    => '',
    'apellidos' => '',
    'correo'    => '',
    'telefono'  => '',
    'IDUsuario' => ''
);

if ($resultadoConsulta && mysqli_num_rows($resultadoConsulta) > 0) {
    $DatosClientes = mysqli_fetch_assoc($resultadoConsulta);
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
    <h2>Modificar Cliente</h2>
    <span class="badge-id">ID Cliente: #<?=$DatosClientes['IDCliente']?></span>
</div>

<div class="form-container-blooming">
    <form name="formClientes" id="formClientes" action="http://localhost/blooming/?accion=actualizarClientes" method="POST">
        <input type="hidden" name="txtIDCliente" id="txtIDCliente" value="<?=$DatosClientes['IDCliente']?>" required />

        <div class="form-group-row">
            <div>
                <label for="txtnombre">Nombre(s)*</label>
                <input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosClientes['nombre']?>" required />
            </div>
            <div>
                <label for="txtapellidos">Apellidos*</label>
                <input type="text" name="txtapellidos" id="txtapellidos" value="<?=$DatosClientes['apellidos']?>" required />
            </div>
        </div>

        <div class="form-group-row">
            <div>
                <label for="txtcorreo">Correo Electrónico*</label>
                <input type="email" name="txtcorreo" id="txtcorreo" value="<?=$DatosClientes['correo']?>" required />
            </div>
            <div>
                <label for="txttelefono">Teléfono*</label>
                <input type="text" name="txttelefono" id="txttelefono" value="<?=$DatosClientes['telefono']?>" required />
            </div>
        </div>

        <div>
            <label for="txtIDUsuario">ID Usuario Asignado</label>
            <input type="text" name="txtIDUsuario" id="txtIDUsuario" value="<?=$DatosClientes['IDUsuario']?>" placeholder="Opcional" />
        </div>

        <div class="actions-container">
            <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar Cambios" />
            <a href="http://localhost/blooming/?accion=verClientes" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>