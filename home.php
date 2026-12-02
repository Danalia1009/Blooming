<style>
    .welcome-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        background: linear-gradient(135deg, var(--rosa-suave) 0%, #FFFFFF 100%);
        padding: 35px;
        border-radius: 16px;
        margin-bottom: 30px;
        border: 1px solid var(--borde-suave);
    }

    .welcome-text h2 {
        font-size: 2.2rem;
        color: var(--rosa-viejo);
        border: none;
        margin-bottom: 10px;
    }

    .welcome-text p {
        color: var(--texto-suave);
        font-size: 1.05rem;
        max-width: 600px;
    }

    .lily-img {
        max-height: 180px;
        width: auto;
        filter: drop-shadow(0 8px 15px rgba(0,0,0,0.06));
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .dash-card {
        background: #FFFFFF;
        padding: 22px;
        border-radius: 14px;
        border: 1px solid var(--borde-suave);
        box-shadow: var(--sombra-tarjeta);
        transition: transform 0.2s ease;
    }

    .dash-card:hover {
        transform: translateY(-4px);
    }

    .dash-card h4 {
        color: var(--verde-te);
        font-size: 1.1rem;
        margin-bottom: 8px;
    }

    .dash-card p {
        font-size: 0.88rem;
        color: var(--texto-suave);
    }
</style>

<div class="welcome-hero">
    <div class="welcome-text">
        <h2>¡Bienvenido al Panel de Blooming!</h2>
        <p>Gestiona clientes, catálogo de flores, inventarios y ventas con facilidad en tu jardín administrativo.</p>
    </div>
    <!-- Imagen del personaje LILY -->
    <img src="imagenes/LILY.png" alt="Lily Blooming" class="lily-img" onerror="this.style.display='none'">
</div>

<h3>Panel de Control Rápido</h3>
<div class="dashboard-grid">
    <div class="dash-card">
        <h4>Catálogo Floral</h4>
        <p>Administra las variedades de flores, colores y disponibilidad.</p>
    </div>
    <div class="dash-card">
        <h4>Clientes & Ventas</h4>
        <p>Revisa el historial de pedidos e información de tus clientes registrados.</p>
    </div>
    <div class="dash-card">
        <h4>Inventario & Sucursales</h4>
        <p>Mantén un control preciso de la mercancía en cada una de las sucursales.</p>
    </div>
    <div class="dash-card">
        <h4>Temporadas</h4>
        <p>Organiza catálogos especiales para fechas festivas y promociones.</p>
    </div>
</div>