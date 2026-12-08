<div class="caja-ingreso">
    <h1 class="mb-3"><i class="bi bi-key"></i> Recuperar clave</h1>
    <p class="lead">Escriba su RUT o correo. Le enviaremos un enlace a su correo para crear una clave nueva.</p>

    <div class="tarjeta">
        <form method="post" action="<?= direccion('/recuperar-clave') ?>">
            <?= campo_seguridad() ?>
            <div class="mb-4">
                <label for="usuario" class="form-label">Su RUT o correo electrónico</label>
                <input type="text" class="form-control form-control-lg" id="usuario" name="usuario" required autofocus data-rut>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-envelope"></i> Enviarme el enlace
            </button>
        </form>
    </div>

    <div class="alert alert-light border mt-4">
        <i class="bi bi-info-circle"></i>
        ¿No tiene correo registrado? La directiva puede darle una clave nueva en la sede social.
    </div>

    <a href="<?= direccion('/') ?>" class="btn btn-link"><i class="bi bi-arrow-left"></i> Volver al inicio</a>
</div>
