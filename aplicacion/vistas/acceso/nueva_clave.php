<div class="caja-ingreso">
    <h1 class="mb-3"><i class="bi bi-shield-lock"></i> Crear nueva clave</h1>
    <p class="lead">Elija una clave que pueda recordar (mínimo 6 caracteres).</p>

    <div class="tarjeta">
        <form method="post" action="<?= direccion('/nueva-clave') ?>">
            <?= campo_seguridad() ?>
            <input type="hidden" name="codigo" value="<?= escapar($codigo) ?>">

            <div class="mb-3">
                <label for="clave" class="form-label">Nueva clave</label>
                <div class="input-group">
                    <input type="password" class="form-control form-control-lg" id="clave" name="clave" minlength="6" required autocomplete="new-password">
                    <button type="button" class="btn btn-outline-secondary" data-ver-clave="clave"><i class="bi bi-eye"></i> Ver</button>
                </div>
            </div>
            <div class="mb-4">
                <label for="clave_repetida" class="form-label">Repita la nueva clave</label>
                <input type="password" class="form-control form-control-lg" id="clave_repetida" name="clave_repetida" minlength="6" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Guardar clave</button>
        </form>
    </div>
</div>
