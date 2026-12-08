<h1 class="mb-4"><i class="bi bi-person-circle"></i> Mi cuenta</h1>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="tarjeta">
            <h2 class="h4">Mis datos</h2>
            <dl class="row mb-0 fs-5">
                <dt class="col-sm-3">Nombre</dt><dd class="col-sm-9"><?= escapar($socio['nombre']) ?></dd>
                <dt class="col-sm-3">RUT</dt><dd class="col-sm-9"><?= escapar(rut_formato($socio['rut'])) ?></dd>
                <dt class="col-sm-3">Socio desde</dt><dd class="col-sm-9"><?= fecha($socio['fecha_ingreso']) ?></dd>
            </dl>
            <p class="form-text mb-0 mt-2">Si su nombre o RUT tienen un error, avise a la directiva.</p>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="tarjeta h-100">
            <h2 class="h4"><i class="bi bi-envelope"></i> Correo electrónico</h2>
            <p class="text-body-secondary">Aquí le llegan los comprobantes de pago y el enlace para recuperar su clave.</p>
            <form method="post" action="<?= direccion('/mi-cuenta/correo') ?>">
                <?= campo_seguridad() ?>
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" id="correo" name="correo" value="<?= escapar($socio['correo']) ?>"
                           placeholder="nombre@gmail.com" required autocomplete="email">
                </div>
                <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar correo</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="tarjeta h-100">
            <h2 class="h4"><i class="bi bi-shield-lock"></i> Cambiar clave</h2>
            <form method="post" action="<?= direccion('/mi-cuenta/clave') ?>">
                <?= campo_seguridad() ?>
                <div class="mb-3">
                    <label for="actual" class="form-label">Clave actual</label>
                    <input type="password" class="form-control" id="actual" name="actual" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label for="clave" class="form-label">Nueva clave (mínimo 6 caracteres)</label>
                    <input type="password" class="form-control" id="clave" name="clave" minlength="6" required autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label for="clave_repetida" class="form-label">Repita la nueva clave</label>
                    <input type="password" class="form-control" id="clave_repetida" name="clave_repetida" minlength="6" required autocomplete="new-password">
                </div>
                <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Cambiar clave</button>
            </form>
        </div>
    </div>
</div>
