<section class="saludo d-flex align-items-center gap-3 mb-4">
    <div class="avatar" aria-hidden="true"><?= escapar(iniciales(Sesion::nombre())) ?></div>
    <div>
        <h1 class="h2 mb-0">Hola, <?= escapar(explode(' ', Sesion::nombre())[0]) ?></h1>
        <p class="mb-0 text-body-secondary">¿Qué desea hacer hoy?</p>
    </div>
</section>

<?php if ($deuda > 0): ?>
    <div class="tarjeta mb-4 d-flex flex-column flex-md-row align-items-md-center gap-3" style="border-color:#ecc79c;background:var(--cafe-claro)">
        <i class="bi bi-wallet2 fs-1" style="color:var(--cafe-tronco)"></i>
        <div>
            <h2 class="h4 mb-1">Tiene <?= count($pendientes) ?> cuota(s) pendiente(s)</h2>
            <p class="mb-0">Total a pagar: <strong class="fs-4"><?= pesos($deuda) ?></strong></p>
        </div>
        <a href="<?= direccion('/mis-cuotas') ?>" class="btn boton-destacado btn-lg ms-md-auto">
            <i class="bi bi-credit-card"></i> Pagar ahora
        </a>
    </div>
<?php else: ?>
    <div class="alert alert-success alerta-grande d-flex gap-3 align-items-center mb-4">
        <i class="bi bi-emoji-smile fs-2"></i>
        <div><strong>¡Está al día con sus cuotas!</strong> Muchas gracias por su aporte.</div>
    </div>
<?php endif; ?>

<div class="row g-3 mb-5">
    <div class="col-md-4">
        <a class="acceso" href="<?= direccion('/mis-cuotas') ?>">
            <span class="icono tierra"><i class="bi bi-wallet2"></i></span>
            <div><strong>Mis cuotas</strong><span>Pagar y ver cuotas pendientes y pagadas</span></div>
        </a>
    </div>
    <div class="col-md-4">
        <a class="acceso" href="<?= direccion('/noticias') ?>">
            <span class="icono cielo"><i class="bi bi-newspaper"></i></span>
            <div><strong>Noticias</strong><span>Novedades de nuestra junta de vecinos</span></div>
        </a>
    </div>
    <div class="col-md-4">
        <a class="acceso" href="<?= direccion('/mi-cuenta') ?>">
            <span class="icono"><i class="bi bi-person-circle"></i></span>
            <div><strong>Mi cuenta</strong><span>Cambiar mi correo o mi clave</span></div>
        </a>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="mb-0">Últimas noticias</h2>
    <a href="<?= direccion('/noticias') ?>" class="btn btn-link">Ver todas <i class="bi bi-arrow-right"></i></a>
</div>
<div class="row g-4">
    <?php foreach ($noticias as $noticia): ?>
        <div class="col-md-6 col-lg-4"><?php require BASE_PATH . '/aplicacion/vistas/parciales/noticia_tarjeta.php'; ?></div>
    <?php endforeach; ?>
    <?php if (!$noticias): ?>
        <p class="text-body-secondary">Aún no hay noticias publicadas.</p>
    <?php endif; ?>
</div>
