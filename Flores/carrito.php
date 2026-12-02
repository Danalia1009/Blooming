<?php
// Acción para vaciar el carrito si se solicita
if (isset($_GET['opcion']) && $_GET['opcion'] == 'vaciar') {
    unset($_SESSION['carrito']);
    echo "<script>window.location.href='http://localhost/blooming/?accion=verCarrito';</script>";
    exit();
}

$carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : array();
$subtotalGeneral = 0;
?>

<style>
    .carrito-contenedor {
        background-color: #FFFFFF;
        border-radius: 16px;
        border: 1px solid var(--borde-suave);
        box-shadow: var(--sombra-tarjeta);
        padding: 30px;
        max-width: 850px;
        margin: 10px auto;
    }

    .carrito-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--rosa-suave);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .tabla-resumen-carrito {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .tabla-resumen-carrito th {
        background-color: var(--verde-pastel);
        color: var(--texto-oscuro);
        font-weight: 600;
        padding: 12px;
        text-align: left;
    }

    .tabla-resumen-carrito td {
        padding: 12px;
        border-bottom: 1px solid var(--borde-suave);
        color: var(--texto-oscuro);
    }

    .box-totales {
        margin-top: 20px;
        background-color: var(--crema-fondo);
        padding: 20px;
        border-radius: 12px;
        border: 1px solid var(--borde-suave);
        width: 320px;
        margin-left: auto;
    }

    .linea-total {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .linea-total.gran-total {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--rosa-viejo);
        border-top: 1px solid var(--borde-suave);
        padding-top: 8px;
    }

    .acciones-carrito {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 25px;
    }

    .btn-vaciar {
        color: #E57373;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .btn-vaciar:hover {
        text-decoration: underline;
    }
</style>

<div class="carrito-contenedor">
    <div class="carrito-header">
        <h2>🌸 Carrito de Compras Floral</h2>
        <a href="http://localhost/blooming/?accion=verFlores" class="btn-principal" style="text-decoration:none;">+ Agregar Más Flores</a>
    </div>

    <?php if (!empty($carrito)): ?>
        <table class="tabla-resumen-carrito">
            <thead>
                <tr>
                    <th>Flor</th>
                    <th>Precio Unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($carrito as $item): 
                    $subtotalItem = $item['precio'] * $item['cantidad'];
                    $subtotalGeneral += $subtotalItem;
                ?>
                    <tr>
                        <td><strong><?=$item['nombre']?></strong></td>
                        <td>$<?=number_format($item['precio'], 2)?> MXN</td>
                        <td><?=$item['cantidad']?></td>
                        <td>$<?=number_format($subtotalItem, 2)?> MXN</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php 
            $iva = $subtotalGeneral * 0.16;
            $total = $subtotalGeneral + $iva;
        ?>

        <div class="box-totales">
            <div class="linea-total">
                <span>Subtotal:</span>
                <span>$<?=number_format($subtotalGeneral, 2)?> MXN</span>
            </div>
            <div class="linea-total">
                <span>IVA (16%):</span>
                <span>$<?=number_format($iva, 2)?> MXN</span>
            </div>
            <div class="linea-total gran-total">
                <span>Total:</span>
                <span>$<?=number_format($total, 2)?> MXN</span>
            </div>
        </div>

        <div class="acciones-carrito">
            <a href="http://localhost/blooming/?accion=verCarrito&opcion=vaciar" class="btn-vaciar">Vaciar Carrito 🗑️</a>
            <button onclick="alert('¡Gracias por elegir Blooming! Tu pedido ha sido procesado.')" class="btn-principal" style="background-color: var(--rosa-viejo);">
                Confirmar y Pedir 🌸
            </button>
        </div>

    <?php else: ?>
        <div style="text-align:center; padding: 40px 0;">
            <p style="font-size: 1.1rem; color: var(--texto-suave);">Tu carrito floral está vacío actualmente.</p>
            <br>
            <a href="http://localhost/blooming/?accion=verFlores" class="btn-principal" style="text-decoration:none;">Ir al Catálogo de Flores</a>
        </div>
    <?php endif; ?>
</div>