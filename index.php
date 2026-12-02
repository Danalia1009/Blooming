<?php
// Iniciar sesión para el funcionamiento del carrito de compras
session_start();

// Recibir la variable acción enviada por URL
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blooming - Panel Administrativo</title>
    <!-- Fuentes de Google Fonts para estética floral y moderna -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --rosa-viejo: #C88EA7;
            --rosa-suave: #F4E3ED;
            --rosa-brillo: rgba(200, 142, 167, 0.35);
            --verde-te: #97A97C;
            --verde-pastel: #CFE1B9;
            --verde-brillo: rgba(151, 169, 124, 0.30);
            --crema-fondo: #FAF7F2;
            --crema-tarjeta: #FFFFFF;
            --texto-oscuro: #4A3E3D;
            --texto-suave: #7A6C6B;
            --borde-suave: #E8DFD8;
            --sombra-sutil: 0 12px 35px rgba(151, 169, 124, 0.12);
            --sombra-tarjeta: 0 4px 15px rgba(0, 0, 0, 0.03);
            --radio-borde: 20px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--crema-fondo);
            background-image: 
                radial-gradient(circle at 20% 25%, rgba(244, 227, 237, 0.65) 0%, transparent 45%),
                radial-gradient(circle at 80% 75%, rgba(207, 225, 185, 0.45) 0%, transparent 50%),
                radial-gradient(#E3D5CA 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 28px 28px;
            color: var(--texto-oscuro);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
        }

        /* Contenedor de pétalos flotantes de fondo */
        #petalos-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .petalo-flotante {
            position: absolute;
            top: -50px;
            pointer-events: auto;
            cursor: pointer;
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1), opacity 0.4s ease;
            filter: drop-shadow(0 3px 6px rgba(200, 142, 167, 0.25));
            user-select: none;
        }

        .petalo-flotante:hover {
            transform: scale(1.45) rotate(45deg) !important;
            filter: drop-shadow(0 0 10px rgba(200, 142, 167, 0.7));
        }

        .destello-clic {
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            font-size: 1.1rem;
            animation: brotarFlor 0.85s ease-out forwards;
        }

        @keyframes brotarFlor {
            0% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(0.4) rotate(0deg);
            }
            100% {
                opacity: 0;
                transform: translate(var(--tx), var(--ty)) scale(1.3) rotate(180deg);
            }
        }

        .main-container {
            flex: 1;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 35px 20px;
            position: relative;
            z-index: 2;
        }

        @keyframes brilloFloralBorde {
            0%, 100% {
                box-shadow: 
                    0 10px 35px rgba(200, 142, 167, 0.16),
                    0 0 18px rgba(244, 227, 237, 0.85),
                    inset 0 0 0 1px rgba(200, 142, 167, 0.25);
                border-color: #E6C7D6;
            }
            50% {
                box-shadow: 
                    0 14px 40px rgba(151, 169, 124, 0.22),
                    0 0 24px rgba(207, 225, 185, 0.85),
                    inset 0 0 0 1px rgba(151, 169, 124, 0.35);
                border-color: #C5D8B0;
            }
        }

        .content-card {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
            border-radius: var(--radio-borde);
            padding: 40px;
            border: 1.5px solid var(--borde-suave);
            margin-bottom: 30px;
            position: relative;
            animation: brilloFloralBorde 6s infinite ease-in-out;
        }

        .adorno-esquina {
            position: absolute;
            font-size: 1.4rem;
            opacity: 0.75;
            pointer-events: none;
            transition: transform 0.4s ease;
        }
        .esquina-tl { top: 14px; left: 16px; color: var(--rosa-viejo); }
        .esquina-tr { top: 14px; right: 16px; color: var(--verde-te); }
        .esquina-bl { bottom: 14px; left: 16px; color: var(--verde-te); }
        .esquina-br { bottom: 14px; right: 16px; color: var(--rosa-viejo); }

        .content-card:hover .adorno-esquina {
            transform: rotate(20deg) scale(1.1);
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            color: var(--texto-oscuro);
            margin-bottom: 20px;
            font-weight: 600;
        }

        h2 {
            font-size: 1.85rem;
            color: var(--rosa-viejo);
            border-bottom: 2px solid var(--rosa-suave);
            padding-bottom: 10px;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            background-color: #FFFFFF;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--sombra-tarjeta);
            border: 1px solid var(--borde-suave);
        }

        th {
            background-color: var(--verde-pastel);
            color: var(--texto-oscuro);
            font-weight: 600;
            padding: 14px 18px;
            text-align: left;
            font-size: 0.95rem;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--borde-suave);
            color: var(--texto-suave);
            font-size: 0.95rem;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #FAF5F8;
        }

        td a {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: inline-block;
        }

        form {
            display: grid;
            gap: 18px;
            max-width: 600px;
            margin-top: 20px;
        }

        label {
            font-weight: 500;
            color: var(--texto-oscuro);
            font-size: 0.95rem;
        }

        input[type="text"], input[type="email"], input[type="number"], input[type="date"], select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--borde-suave);
            border-radius: 12px;
            background-color: #FAFAFA;
            font-family: 'Outfit', sans-serif;
            color: var(--texto-oscuro);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="number"]:focus, input[type="date"]:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--rosa-viejo);
            box-shadow: 0 0 0 3px rgba(200, 142, 167, 0.2);
            background-color: #FFFFFF;
        }

        input[type="submit"], .btn-principal {
            background-color: var(--verde-te);
            color: #FFFFFF;
            border: none;
            padding: 12px 28px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(151, 169, 124, 0.3);
            width: fit-content;
            margin-top: 10px;
        }

        input[type="submit"]:hover, .btn-principal:hover {
            background-color: #839568;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(151, 169, 124, 0.4);
        }

        .debug-bar {
            background: linear-gradient(90deg, var(--rosa-suave) 0%, #FDF7FA 100%);
            color: var(--rosa-viejo);
            padding: 8px 18px;
            font-size: 0.85rem;
            border-radius: 20px;
            border: 1px solid #EAD1DE;
            margin-bottom: 22px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(200, 142, 167, 0.12);
        }

        #btn-volver-arriba {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rosa-viejo) 0%, #D9A5BC 100%);
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            box-shadow: 0 6px 20px rgba(200, 142, 167, 0.45);
            cursor: pointer;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            line-height: 1;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) scale(0.9);
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        #btn-volver-arriba.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        #btn-volver-arriba:hover {
            background: linear-gradient(135deg, var(--verde-te) 0%, #AEC094 100%);
            transform: translateY(-4px) scale(1.08);
            box-shadow: 0 10px 25px rgba(151, 169, 124, 0.5);
        }

        #btn-volver-arriba span.flecha {
            font-size: 0.85rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div id="petalos-canvas" aria-hidden="true"></div>

<?php
include("menu.php");
?>

<div class="main-container">
    <div class="content-card">
        <span class="adorno-esquina esquina-tl">✿</span>
        <span class="adorno-esquina esquina-tr">🌿</span>
        <span class="adorno-esquina esquina-bl">🌿</span>
        <span class="adorno-esquina esquina-br">✿</span>

        <?php if(!empty($accion)): ?>
            <div class="debug-bar">🌸 Sección actual: <strong><?=$accion?></strong></div>
        <?php endif; ?>

        <?php
        switch($accion)
        {
            // --- MODULO DE CARRITO ---
            case "verCarrito":
                include("Flores/carrito.php");
                break;

            case "agregarCarrito":
                include("Flores/agregarCarrito.php");
                break;

            // --- CLIENTES ---
            case "verClientes":
                include("Clientes/listaClientes.php");
                break;

            case "verformularioClientes":
                include("Clientes/formularioClientes.php");
                break;

            case "ModificarClientes":
                include("Clientes/formularioModificarClientes.php");
                break;

            case "actualizarClientes":
                include("Clientes/updateClientes.php");
                break;

            case "eliminarClientes":
                include("Clientes/deleteClientes.php");
                break;

            // --- EMPLEADOS ---
            case "verEmpleados":
                include("Empleados/listaEmpleados.php");
                break;
            
            case "verformularioEmpleados":
                include("Empleados/formularioEmpleados.php");
                break;

            case "ModificarEmpleados":
                include("Empleados/formularioModificarEmpleados.php");
                break;

            case "actualizarEmpleados":
                include("Empleados/updateEmpleados.php");
                break;

            case "eliminarEmpleados":
                include("Empleados/deleteEmpleados.php");
                break;

            // --- TEMPORADAS ---
            case "verTemporadas":
                include("Temporadas/listaTemporadas.php");
                break;
            
            case "verformularioTemporadas":
                include("Temporadas/formularioTemporadas.php");
                break;

            case "ModificarTemporadas":
                include("Temporadas/formularioModificarTemporadas.php");
                break;

            case "actualizarTemporadas":
                include("Temporadas/updateTemporadas.php");
                break;

            case "eliminarTemporadas":
                include("Temporadas/deleteTemporadas.php");
                break;

            // --- SUCURSALES ---
            case "verSucursales":
                include("Sucursales/listaSucursales.php");
                break;
            
            case "verformularioSucursales":
                include("Sucursales/formularioSucursales.php");
                break;

            case "ModificarSucursales":
                include("Sucursales/formularioModificarSucursales.php");
                break;

            case "actualizarSucursales":
                include("Sucursales/updateSucursales.php");
                break;
        
            case "eliminarSucursales":
                include("Sucursales/deleteSucursales.php");
                break;

            // --- INVENTARIO ---
            case "verInventario":
                include("Inventario/listaInventario.php");
                break;
            
            case "verformularioInventario":
                include("Inventario/formularioInventario.php");
                break;

            case "ModificarInventario":
                include("Inventario/formularioModificarInventario.php");
                break;

            case "actualizarInventario":
                include("Inventario/updateInventario.php");
                break;

            case "eliminarInventario":
                include("Inventario/deleteInventario.php");
                break;

            // --- FLORES ---
            case "verFlores":
                include("Flores/listaFlores.php");
                break;
            
            case "verformularioFlores":
                include("Flores/formularioFlores.php");
                break;

            case "ModificarFlores":
                include("Flores/formularioModificarFlores.php");
                break;

            case "actualizarFlores":
                include("Flores/updateFlores.php");
                break;

            case "eliminarFlores":
                include("Flores/deleteFlores.php");
                break;

            // --- CATEGORIAS ---
            case "verCategorias":
                include("Categorias/listaCategorias.php");
                break;
            
            case "verformularioCategorias":
                include("Categorias/formularioCategorias.php");
                break;

            case "ModificarCategorias":
                include("Categorias/formularioModificarCategorias.php");
                break;

            case "actualizarCategorias":
                include("Categorias/updateCategorias.php");
                break;

            case "eliminarCategorias":
                include("Categorias/deleteCategorias.php");
                break;
            
            // --- OCASIONES ---
            case "verOcasiones":
                include("Ocasiones/listaOcasiones.php");
                break;
            
            case "verformularioOcasiones":
                include("Ocasiones/formularioOcasiones.php");
                break;

            case "ModificarOcasiones":
                include("Ocasiones/formularioModificarOcasiones.php");
                break;

            case "actualizarOcasiones":
                include("Ocasiones/updateOcasiones.php");
                break;

            case "eliminarOcasiones":
                include("Ocasiones/deleteOcasiones.php");
                break;

            // --- COMPLEMENTOS ---
            case "verComplementos":
                include("Complementos/listaComplementos.php");
                break;
            
            case "verformularioComplementos":
                include("Complementos/formularioComplementos.php");
                break;

            case "ModificarComplementos":
                include("Complementos/formularioModificarComplementos.php");
                break;

            case "actualizarComplementos":
                include("Complementos/updateComplementos.php");
                break;

            case "eliminarComplementos":
                include("Complementos/deleteComplementos.php");
                break;

            // --- VENTAS ---
            case "verVentas":
                include("Ventas/listaVentas.php");
                break;
            
            case "verformularioVentas":
                include("Ventas/formularioVentas.php");
                break;

            case "modificarVentas":
            case "ModificarVentas":
                include("Ventas/formularioModificarVentas.php");
                break;

            case "actualizarVentas":
                include("Ventas/updateVentas.php");
                break;
            
            case "eliminarVentas":
                include("Ventas/deleteVentas.php");
                break;

            // --- INICIO ---
            default:
                include("home.php");
                break;
        }
        ?>
    </div>
</div>

<button id="btn-volver-arriba" title="Volver arriba" aria-label="Volver arriba">
    <span class="flecha">↑</span>
    <span>🌸</span>
</button>

<?php
include("piedepagina.php");
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('petalos-canvas');
    const btnArriba = document.getElementById('btn-volver-arriba');

    const coloresPetalos = ['#F4E3ED', '#E8C5D5', '#C88EA7', '#CFE1B9', '#FCEEF5'];
    const formasSVG = [
        '<svg viewBox="0 0 30 30" width="100%" height="100%"><path d="M15 2 C24 8, 28 20, 15 28 C2 20, 6 8, 15 2 Z" fill="COLOR_PLACEHOLDER"/></svg>',
        '<svg viewBox="0 0 30 30" width="100%" height="100%"><path d="M15 3 C22 3, 27 12, 22 22 C18 28, 12 28, 8 22 C3 12, 8 3, 15 3 Z" fill="COLOR_PLACEHOLDER"/></svg>'
    ];

    const cantidadPetalos = 22;
    const petalos = [];

    function crearPetalo(inicioAleatorioY = false) {
        const el = document.createElement('div');
        el.classList.add('petalo-flotante');

        const tamano = Math.random() * 16 + 14;
        const color = coloresPetalos[Math.floor(Math.random() * coloresPetalos.length)];
        const svg = formasSVG[Math.floor(Math.random() * formasSVG.length)].replace('COLOR_PLACEHOLDER', color);

        el.style.width = `${tamano}px`;
        el.style.height = `${tamano}px`;
        el.innerHTML = svg;

        const petaloObj = {
            el: el,
            x: Math.random() * window.innerWidth,
            y: inicioAleatorioY ? Math.random() * window.innerHeight : -40,
            velocidadY: Math.random() * 0.9 + 0.55,
            velocidadX: (Math.random() - 0.5) * 0.6,
            angulo: Math.random() * 360,
            velocidadGiro: (Math.random() - 0.5) * 1.8,
            oscilacion: Math.random() * Math.PI * 2,
            velocidadOscilacion: Math.random() * 0.02 + 0.01,
            empujonX: 0,
            empujonY: 0
        };

        el.addEventListener('click', (e) => {
            e.stopPropagation();
            crearBroteFloral(e.clientX, e.clientY);
            petaloObj.y = -40;
            petaloObj.x = Math.random() * window.innerWidth;
        });

        canvas.appendChild(el);
        return petaloObj;
    }

    for (let i = 0; i < cantidadPetalos; i++) {
        petalos.push(crearPetalo(true));
    }

    let mouseX = -1000;
    let mouseY = -1000;

    window.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
    });

    function animarPetalos() {
        petalos.forEach(p => {
            p.oscilacion += p.velocidadOscilacion;
            p.y += p.velocidadY + p.empujonY;
            p.x += Math.sin(p.oscilacion) * 0.75 + p.velocidadX + p.empujonX;
            p.angulo += p.velocidadGiro;

            p.empujonX *= 0.92;
            p.empujonY *= 0.92;

            const dx = p.x - mouseX;
            const dy = p.y - mouseY;
            const distancia = Math.sqrt(dx * dx + dy * dy);

            if (distancia < 95) {
                const fuerza = (95 - distancia) / 95;
                p.empujonX += (dx / distancia) * fuerza * 1.4;
                p.empujonY += (dy / distancia) * fuerza * 1.4;
            }

            if (p.y > window.innerHeight + 40) {
                p.y = -40;
                p.x = Math.random() * window.innerWidth;
            }
            if (p.x > window.innerWidth + 40) p.x = -30;
            if (p.x < -40) p.x = window.innerWidth + 30;

            p.el.style.transform = `translate3d(${p.x}px, ${p.y}px, 0) rotate(${p.angulo}deg)`;
        });

        requestAnimationFrame(animarPetalos);
    }

    animarPetalos();

    const iconosBrote = ['🌸', '🌷', '✨', '🌿', '💮'];
    function crearBroteFloral(x, y) {
        for (let i = 0; i < 5; i++) {
            const particula = document.createElement('span');
            particula.classList.add('destello-clic');
            particula.textContent = iconosBrote[Math.floor(Math.random() * iconosBrote.length)];
            
            const angulo = (Math.PI * 2 * i) / 5 + (Math.random() * 0.5);
            const distancia = 35 + Math.random() * 35;
            const tx = Math.cos(angulo) * distancia + 'px';
            const ty = Math.sin(angulo) * distancia + 'px';

            particula.style.left = x + 'px';
            particula.style.top = y + 'px';
            particula.style.setProperty('--tx', tx);
            particula.style.setProperty('--ty', ty);

            document.body.appendChild(particula);
            setTimeout(() => particula.remove(), 850);
        }
    }

    document.addEventListener('click', (e) => {
        if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'SELECT') {
            crearBroteFloral(e.clientX, e.clientY);
        }
    });

    window.addEventListener('scroll', () => {
        if (window.scrollY > 220) {
            btnArriba.classList.add('visible');
        } else {
            btnArriba.classList.remove('visible');
        }
    });

    btnArriba.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>

</body>
</html>