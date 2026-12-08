<div class="caja-ingreso">
    <div class="text-center mb-4">
        <img src="<?= recurso('imagenes/logo_junta.png') ?>" alt="Logo Junta de Vecinos Brisas del Parque San Francisco" class="logo-grande mb-3">
        <h1 class="mb-1">Bienvenido(a)</h1>
        <p class="lead mb-0"><?= escapar(configuracion('aplicacion.nombre')) ?></p>
    </div>

    <div class="tarjeta">
        <form method="post" action="<?= direccion('/ingresar') ?>" novalidate>
            <?= campo_seguridad() ?>

            <div class="mb-4">
                <label for="usuario" class="form-label">Su RUT o correo electrónico</label>
                <input type="text" class="form-control form-control-lg" id="usuario" name="usuario"
                       value="<?= valor_anterior('usuario') ?>" placeholder="Ej: 12.345.678-5" autocomplete="username" required autofocus data-rut>
                <div class="form-text">Puede escribir su RUT con o sin puntos.</div>
            </div>

            <div class="mb-4">
                <label for="clave" class="form-label">Su clave</label>
                <div class="input-group">
                    <input type="password" class="form-control form-control-lg" id="clave" name="clave"
                           autocomplete="current-password" required>
                    <button type="button" class="btn btn-outline-secondary" data-ver-clave="clave">
                        <i class="bi bi-eye"></i> Ver
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-box-arrow-in-right"></i> Ingresar
            </button>
        </form>

        <hr class="my-4">

        <a href="<?= direccion('/recuperar-clave') ?>" class="btn btn-outline-primary w-100">
            <i class="bi bi-key"></i> Olvidé mi clave
        </a>
    </div>

    <p class="text-center mt-4 text-body-secondary">
        ¿Necesita ayuda? Acérquese a la directiva en la sede social.
    </p>
</div>
