<style>
    .footer-blooming {
        background-color: #FFFFFF;
        border-top: 1px solid var(--borde-suave);
        padding: 25px 20px;
        text-align: center;
        margin-top: auto;
    }

    .footer-content p {
        color: var(--texto-suave);
        font-size: 0.9rem;
    }

    .footer-slogan {
        font-family: 'Playfair Display', serif;
        color: var(--rosa-viejo);
        font-style: italic;
        font-size: 0.95rem;
        margin-top: 5px;
    }
</style>

<footer class="footer-blooming">
    <div class="footer-content">
        <p>&copy; <?=date('Y')?> <strong>Blooming</strong> — Sistema de Gestión Administrativa para Florería.</p>
        <p class="footer-slogan">"Jardines efímeros para almas que renacen en pétalos"</p>
    </div>
</footer>