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

$ListaClientes = array();

if (!$errorConexion) {
    // Consulta SQL para obtener los clientes registrados
    $query = "SELECT IDCliente, nombre, apellidos, correo, telefono, IDUsuario FROM clientes";
    $resultadoConsulta = mysqli_query($conexionBaseDatos, $query);

    if ($resultadoConsulta && mysqli_num_rows($resultadoConsulta) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultadoConsulta)) {
            $ListaClientes[] = array(
                'IDCliente' => $renglon['IDCliente'],
                'nombre'    => $renglon['nombre'],
                'apellidos' => $renglon['apellidos'],
                'correo'    => $renglon['correo'],
                'telefono'  => $renglon['telefono'],
                'IDUsuario' => $renglon['IDUsuario']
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
        padding: 14px 16px;
        text-align: left;
        border-bottom: 2px solid var(--borde-suave);
        border-right: 1px solid #C1D5AA;
        font-size: 0.95rem;
    }

    .tabla-blooming th:last-child {
        border-right: none;
    }

    .tabla-blooming td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--borde-suave);
        border-right: 1px solid #F0EAE5;
        color: var(--texto-oscuro);
        font-size: 0.92rem;
        vertical-align: middle;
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
        padding: 8px 16px;
        border-radius: 22px;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        text-decoration: none;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Destello deslizante al pasar el cursor */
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

    /* Estilo Rosa Pastel / Rosa Viejo para Modificar */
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

    /* Estilo Rosa Coral / Rosado Intenso para Eliminar */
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
    <h2>Directorio de Clientes</h2>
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
    <table class="tabla-blooming">
        <thead>
            <tr>
                <th>IDCliente</th>
                <th>nombre</th>
                <th>apellidos</th>
                <th>correo</th>
                <th>teléfono</th>
                <th>IDUsuario</th>
                <th colspan="2" style="text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ListaClientes)): ?>
                <?php foreach ($ListaClientes as $renglon): ?>
                    <tr>
                        <td><strong>#<?=$renglon['IDCliente']?></strong></td>
                        <td><?=$renglon['nombre']?></td>
                        <td><?=$renglon['apellidos']?></td>
                        <td><?=$renglon['correo']?></td>
                        <td><?=$renglon['telefono']?></td>
                        <td><?=$renglon['IDUsuario']?></td>
                        <td style="text-align: center;">
                            <a href="http://localhost/blooming/?accion=ModificarClientes&IDCliente=<?=$renglon['IDCliente']?>" class="btn-floral-accion btn-rosa-modificar">
                                <span class="icono-petalo">🌸</span> MODIFICAR
                            </a>
                        </td>
                        <td style="text-align: center;">
                            <a href="http://localhost/blooming/?accion=eliminarClientes&IDCliente=<?=$renglon['IDCliente']?>" class="btn-floral-accion btn-rosa-eliminar">
                                <span class="icono-petalo">🥀</span> ELIMINAR
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="tabla-vacia">No hay clientes registrados en la base de datos.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>