<style>
    .header-blooming {
        background-color: #FFFFFF;
        border-bottom: 1px solid var(--borde-suave);
        box-shadow: var(--sombra-tarjeta);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .top-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 40px;
        max-width: 1300px;
        margin: 0 auto;
    }

    .brand-container {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-img {
        height: 50px;
        width: auto;
        object-fit: contain;
    }

    .brand-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--rosa-viejo);
        letter-spacing: 1px;
    }

    .slogan-text {
        font-size: 0.85rem;
        color: var(--texto-suave);
        font-style: italic;
    }

    /* Navegación y Submenús */
    nav.nav-blooming {
        background-color: var(--crema-fondo);
        border-top: 1px solid var(--borde-suave);
    }

    .menu-horizontal {
        list-style: none;
        display: flex;
        justify-content: center;
        max-width: 1300px;
        margin: 0 auto;
        padding: 0;
    }

    .menu-horizontal > li {
        position: relative;
    }

    .menu-horizontal > li > a, .menu-horizontal > li > span {
        display: block;
        padding: 14px 20px;
        color: var(--texto-oscuro);
        font-weight: 500;
        font-size: 0.95rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .menu-horizontal > li:hover > a, 
    .menu-horizontal > li:hover > span {
        background-color: var(--rosa-suave);
        color: var(--rosa-viejo);
    }

    /* Submenú Flotante Estilizado */
    .menu-horizontal ul {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #FFFFFF;
        min-width: 220px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-radius: 0 0 12px 12px;
        border: 1px solid var(--borde-suave);
        list-style: none;
        padding: 8px 0;
        z-index: 999;
    }

    .menu-horizontal li:hover > ul {
        display: block;
    }

    .menu-horizontal ul li a {
        padding: 10px 20px;
        display: block;
        color: var(--texto-oscuro);
        text-decoration: none;
        font-size: 0.9rem;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .menu-horizontal ul li a:hover {
        background-color: var(--verde-pastel);
        color: var(--texto-oscuro);
    }
</style>

<header class="header-blooming">
    <div class="top-header">
        <div class="brand-container">
            <!-- Imagen del logo local -->
            <img src="imagenes/Isotipo.jpeg" alt="Blooming Logo" class="logo-img" onerror="this.style.display='none'">
            <div>
                <h1 class="brand-title">Blooming</h1>
                <p class="slogan-text">"Jardines efímeros para almas que renacen en pétalos"</p>
            </div>
        </div>
    </div>

    <nav class="nav-blooming">
        <ul class="menu-horizontal">
            <li><a href="http://localhost/blooming/">Inicio</a></li>
            
            <li>
                <span>Clientes ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verClientes">Lista Clientes</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioClientes">Formulario Clientes</a></li>
                </ul>
            </li>

            <li>
                <span>Empleados ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verEmpleados">Lista Empleados</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioEmpleados">Formulario Empleados</a></li>
                </ul>
            </li>

            <li>
                <span>Temporadas ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verTemporadas">Lista Temporadas</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioTemporadas">Formulario Temporadas</a></li>
                </ul>
            </li>

            <li>
                <span>Sucursales ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verSucursales">Lista Sucursales</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioSucursales">Formulario Sucursales</a></li>
                </ul>
            </li>

            <li>
                <span>Inventario ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verInventario">Lista Inventario</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioInventario">Formulario Inventario</a></li>
                </ul>
            </li>

           

            <li>
                <span>Categorías ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verCategorias">Lista Categorías</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioCategorias">Formulario Categorías</a></li>
                </ul>
            </li>

            <li>
                <span>Ocasiones ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verOcasiones">Lista Ocasiones</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioOcasiones">Formulario Ocasiones</a></li>
                </ul>
            </li>

            <li>
                <span>Complementos ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verComplementos">Lista Complementos</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioComplementos">Formulario Complementos</a></li>
                </ul>
            </li>

            <li>
                <span>Ventas ▾</span>
                <ul>
                    <li><a href="http://localhost/blooming/?accion=verVentas">Lista Ventas</a></li>
                    <li><a href="http://localhost/blooming/?accion=verformularioVentas">Formulario Ventas</a></li>
                </ul>
            </li>

            <li>
    <span>Flores ▾</span>
    <ul>
        <li><a href="http://localhost/blooming/?accion=verFlores">Lista Flores</a></li>
        <li><a href="http://localhost/blooming/?accion=verformularioFlores">Formulario Flores</a></li>
        <li><a href="http://localhost/blooming/?accion=verCarrito">🛒 Carrito Floral</a></li>
    </ul>
</li>

        </ul>
    </nav>
</header>