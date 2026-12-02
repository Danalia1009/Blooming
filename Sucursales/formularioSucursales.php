<style>
    .form-contenedor {
        background-color: #FFFFFF;
        border: 1px solid var(--borde-suave);
        border-radius: 16px;
        padding: 35px;
        max-width: 650px;
        box-shadow: var(--sombra-tarjeta);
        margin: 10px auto;
    }

    .form-header {
        border-bottom: 2px solid var(--rosa-suave);
        padding-bottom: 12px;
        margin-bottom: 25px;
    }

    .form-header h2 {
        margin: 0;
        border: none;
        padding: 0;
    }

    .form-header p {
        color: var(--texto-suave);
        font-size: 0.9rem;
        margin-top: 5px;
    }

    .grupo-campo {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 20px;
    }

    .grupo-campo label {
        font-weight: 500;
        color: var(--texto-oscuro);
        font-size: 0.95rem;
    }

    .input-blooming {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--borde-suave);
        border-radius: 10px;
        background-color: #FAFAFA;
        font-family: 'Outfit', sans-serif;
        color: var(--texto-oscuro);
        font-size: 0.95rem;
        transition: all 0.25s ease;
    }

    .input-blooming:focus {
        outline: none;
        border-color: var(--rosa-viejo);
        box-shadow: 0 0 0 4px rgba(200, 142, 167, 0.18);
        background-color: #FFFFFF;
    }

    .grid-2-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .btn-enviar-blooming {
        background-color: var(--verde-te);
        color: #FFFFFF;
        border: none;
        padding: 14px 32px;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 4px 12px rgba(151, 169, 124, 0.35);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
    }

    .btn-enviar-blooming:hover {
        background-color: #839568;
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 18px rgba(151, 169, 124, 0.45);
    }
</style>

<div class="form-contenedor">
    <div class="form-header">
        <h2>Registrar Nueva Sucursal</h2>
        <p>Captura los datos de la nueva sucursal para añadirla al sistema de Blooming.</p>
    </div>

    <!-- Mantiene action apuntando a sucursales/InsertSucursales.php -->
    <form name="formRegistrarSucursales" id="formRegistrarSucursales" action="sucursales/InsertSucursales.php" method="POST">
        <div class="grupo-campo">
            <label for="txtnombre">nombre*</label>
            <input type="text" class="input-blooming" name="txtnombre" id="txtnombre" placeholder="Ej. Blooming" required />
        </div>

        <div class="grid-2-col">
            <div class="grupo-campo">
                <label for="txttelefono">teléfono*</label>
                <input type="text" class="input-blooming" name="txttelefono" id="txttelefono" placeholder="Ej. 664 201 4531" required />
            </div>

            <div class="grupo-campo">
                <label for="txtciudad">ciudad*</label>
                <input type="text" class="input-blooming" name="txtciudad" id="txtciudad" placeholder="Ej. Tijuana" required />
            </div>
        </div>

        <div class="grid-2-col">
            <div class="grupo-campo">
                <label for="txtdireccion">dirección*</label>
                <input type="text" class="input-blooming" name="txtdireccion" id="txtdireccion" placeholder="Ej. Villa Fontana" required />
            </div>

            <div class="grupo-campo">
                <label for="txtestado">estado*</label>
                <input type="text" class="input-blooming" name="txtestado" id="txtestado" placeholder="Ej. Baja California" required />
            </div>
        </div>

        <div style="text-align: right;">
            <button type="submit" name="btnRegistrar" id="btnRegistrar" class="btn-enviar-blooming">
                <span>Guardar Sucursal</span> 🌿
            </button>
        </div>
    </form>
</div>