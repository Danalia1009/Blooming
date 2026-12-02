<?php
$conexionBaseDatos = @new mysqli('localhost', 'root', '', 'blooming');

$errorConexion = false;
$mensajeConexion = "";

if ($conexionBaseDatos->connect_error) {
    $errorConexion = true;
    $mensajeConexion = "Error de conexión: " . $conexionBaseDatos->connect_error;
}

$ListaFlores = array();

if (!$errorConexion) {
    // Consulta SQL de tu base de datos para la tabla flores
    $query = "SELECT IDFlor, nombre, descripcion, color, precio_unitario, estado FROM flores";
    $resultadoConsulta = mysqli_query($conexionBaseDatos, $query);

    if ($resultadoConsulta && mysqli_num_rows($resultadoConsulta) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultadoConsulta)) {
            $ListaFlores[] = $renglon;
        }
    }
}

// Función para asociar cada flor de la BD con su archivo .png exacto en imagenes/Flores/
function obtenerImagenFlor($nombreFlor) {
    // Normalizar texto (minúsculas, sin acentos y ñ -> ni)
    $limpio = mb_strtolower(trim($nombreFlor), 'UTF-8');
    $buscar  = array('á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ');
    $reempl  = array('a', 'e', 'i', 'o', 'u', 'u', 'ni');
    $limpio  = str_replace($buscar, $reempl, $limpio);

    // Diccionario con nombres normalizados => archivo exacto en imagenes/Flores/
    $mapaImagenes = array(
        'alstroemeria' => 'Alstroemeria.png',
        'anemona'      => 'Anemona.png',
        'azucena'      => 'Azucena.png',
        'camelia'      => 'Camelia.png',
        'cempasuchil'  => 'cempasuchil.png',
        'clavel'       => 'Clavel.png',
        'crisantemo'   => 'Crisantemo.png',
        'dalia'        => 'Dalia.png',
        'fresia'       => 'Fresia.png',
        'gardenia'     => 'Gardenia.png',
        'gerbera'      => 'Gerbera.png',
        'girasol'      => 'Girasol.png',
        'gladiola'     => 'Gladiola.png',
        'hortensia'    => 'Hortensia.png',
        'jazmin'       => 'Jazmin.png',
        'lavanda'      => 'Lavanda.png',
        'lirio'        => 'Lirio.png',
        'magnolia'     => 'Magnolia.png',
        'margarita'    => 'Margarita.png',
        'mimosa'       => 'Mimosa.png',
        'narciso'      => 'Narciso.png',
        'orquidea'     => 'Orquidea.png',
        'peonia'       => 'peonia.png',
        'ranunculo'    => 'Ranunculo.png',
        'rosa'         => 'Rosa.png',
        'tulipan'      => 'Tulipan.png'
    );

    if (isset($mapaImagenes[$limpio])) {
        $rutaRelativa = 'imagenes/Flores/' . $mapaImagenes[$limpio];
    } else {
        // Conversión automática a PascalCase como respaldo para flores nuevas
        $pascalCase = str_replace(' ', '', ucwords($limpio));
        $rutaRelativa = 'imagenes/Flores/' . $pascalCase . '.png';
    }

    // Agrega marca de tiempo del archivo para que al reemplazar una imagen con el mismo nombre se actualice al instante
    $rutaFisica = __DIR__ . '/../' . $rutaRelativa;
    if (file_exists($rutaFisica)) {
        return $rutaRelativa . '?v=' . filemtime($rutaFisica);
    }

    return $rutaRelativa;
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
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.82rem;
        font-weight: 500;
        white-space: nowrap;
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

    /* Contenedor seguro para que la tabla nunca sobresalga de la tarjeta */
    .tabla-flores-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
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
        margin-top: 10px;
    }

    .tabla-blooming th {
        background-color: var(--verde-pastel);
        color: var(--texto-oscuro);
        font-weight: 600;
        padding: 12px 10px;
        text-align: left;
        border-bottom: 2px solid var(--borde-suave);
        border-right: 1px solid #C1D5AA;
        font-size: 0.88rem;
    }

    .tabla-blooming th:last-child {
        border-right: none;
    }

    .tabla-blooming td {
        padding: 10px 10px;
        border-bottom: 1px solid var(--borde-suave);
        border-right: 1px solid #F0EAE5;
        color: var(--texto-oscuro);
        font-size: 0.88rem;
        vertical-align: middle;
    }

    .tabla-blooming td:last-child {
        border-right: none;
    }

    /* Tamaño intacto de las imágenes (135px x 135px) */
    .foto-flor {
        width: 135px;
        height: 135px;
        min-width: 135px;
        object-fit: cover;
        border-radius: 14px;
        border: 2px solid var(--rosa-suave);
        box-shadow: 0 4px 12px rgba(200, 142, 167, 0.2);
        display: block;
        margin: 0 auto;
        background-color: var(--crema-fondo);
        transition: transform 0.3s ease;
    }

    .foto-flor:hover {
        transform: scale(1.05);
    }

    .fallback-icono-flor {
        width: 135px;
        height: 135px;
        min-width: 135px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--rosa-suave) 0%, #FAF7F2 100%);
        border: 2px dashed #E5B8CC;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 2.2rem;
        color: var(--rosa-viejo);
    }

    /* Controles limpios y legibles para agregar al carrito */
    .form-agregar-cesta {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0 auto;
        max-width: 110px;
    }

    .tabla-blooming input[type="number"].input-cantidad {
        width: 68px;
        min-width: 68px;
        height: 36px;
        padding: 4px 6px;
        border: 1.5px solid #DFC7D2;
        border-radius: 10px;
        text-align: center;
        font-family: 'Outfit', sans-serif;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--texto-oscuro);
        background-color: #FFFDFC;
        box-sizing: border-box;
    }

    .tabla-blooming input[type="number"].input-cantidad:focus {
        border-color: var(--rosa-viejo);
        box-shadow: 0 0 0 3px rgba(200, 142, 167, 0.2);
        background-color: #FFFFFF;
    }

    .btn-carrito-add {
        background-color: var(--rosa-viejo);
        color: #FFFFFF;
        border: none;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(200, 142, 167, 0.3);
    }

    .btn-carrito-add:hover {
        background-color: #B57993;
        transform: translateY(-2px);
    }

    /* Grupo compacto de botones de acción para ahorrar ancho sin perder estilo */
    .acciones-flores-grupo {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-floral-accion {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 118px;
        padding: 7px 12px;
        border-radius: 22px;
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        text-decoration: none;
        white-space: nowrap;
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
        transform: translateY(-2px) scale(1.03);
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
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 6px 16px rgba(217, 114, 138, 0.38);
    }
</style>

<div class="header-tabla-contenedor">
    <h2>Catálogo de Flores</h2>
    <a href="http://localhost/blooming/?accion=verCarrito" class="btn-carrito-add" style="text-decoration:none; padding:10px 20px; font-size:0.88rem; background-color: var(--verde-te);">
        🛒 Ver Carrito Floral (<?=isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0?>)
    </a>
</div>

<?php if ($errorConexion): ?>
    <div class="badge-status badge-error" style="width: 100%; padding: 14px; margin-bottom: 15px;">
        <?=$mensajeConexion?>
    </div>
<?php else: ?>
    <div class="tabla-flores-wrapper">
        <table class="tabla-blooming">
            <thead>
                <tr>
                    <th>IDFlor</th>
                    <th style="text-align: center;">Imagen</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Color</th>
                    <th>Precio Unitario</th>
                    <th>Estado</th>
                    <th style="text-align: center;">Agregar al Carrito</th>
                    <th style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ListaFlores)): ?>
                    <?php foreach ($ListaFlores as $renglon): ?>
                        <?php $rutaImagen = obtenerImagenFlor($renglon['nombre']); ?>
                        <tr>
                            <td><strong>#<?=$renglon['IDFlor']?></strong></td>
                            <td style="text-align: center;">
                                <img src="<?=$rutaImagen?>" 
                                     alt="<?=$renglon['nombre']?>" 
                                     class="foto-flor"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="fallback-icono-flor" style="display: none;">🌸</div>
                            </td>
                            <td><strong><?=$renglon['nombre']?></strong></td>
                            <td><?=$renglon['descripcion']?></td>
                            <td><?=$renglon['color']?></td>
                            <td style="white-space: nowrap;"><strong>$<?=number_format($renglon['precio_unitario'], 2)?> MXN</strong></td>
                            <td><span class="badge-status badge-exito"><?=$renglon['estado']?></span></td>
                            <td style="text-align: center;">
                                <form action="http://localhost/blooming/?accion=agregarCarrito" method="POST" class="form-agregar-cesta">
                                    <input type="hidden" name="IDFlor" value="<?=$renglon['IDFlor']?>" />
                                    <input type="hidden" name="nombre" value="<?=$renglon['nombre']?>" />
                                    <input type="hidden" name="precio" value="<?=$renglon['precio_unitario']?>" />
                                    
                                    <input type="number" name="cantidad" value="1" min="1" max="50" class="input-cantidad" title="Cantidad" required />
                                    <button type="submit" class="btn-carrito-add">🛒 Añadir</button>
                                </form>
                            </td>
                            <td style="text-align: center;">
                                <div class="acciones-flores-grupo">
                                    <a href="http://localhost/blooming/?accion=ModificarFlores&IDFlor=<?=$renglon['IDFlor']?>" class="btn-floral-accion btn-rosa-modificar">
                                        <span class="icono-petalo">🌸</span> MODIFICAR
                                    </a>
                                    <a href="http://localhost/blooming/?accion=eliminarFlores&IDFlor=<?=$renglon['IDFlor']?>" class="btn-floral-accion btn-rosa-eliminar">
                                        <span class="icono-petalo">🥀</span> ELIMINAR
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:20px;">No hay flores registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>