<div class="mx-auto" style="max-width:560px">
    <div class="tarjeta text-center" style="border:3px dashed #999">
        <span class="badge text-bg-warning fs-6 mb-3">PASARELA DE PRUEBA</span>
        <h1 class="h3">Simulación de pago</h1>
        <p>Esta página reemplaza a Flow / Webpay mientras la app está en desarrollo.</p>
        <p class="fs-5 mb-1">Orden: <strong><?= escapar($transaccion['orden']) ?></strong></p>
        <p class="display-6 fw-bold mb-4"><?= pesos($transaccion['monto']) ?></p>

        <form method="post" action="<?= direccion('/pago/simulado') ?>" class="d-grid gap-3">
            <?= campo_seguridad() ?>
            <input type="hidden" name="codigo" value="<?= escapar($transaccion['codigo_pasarela']) ?>">
            <button name="decision" value="aprobar" class="btn btn-success btn-lg"><i class="bi bi-check-circle"></i> Aprobar pago</button>
            <button name="decision" value="rechazar" class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Rechazar pago</button>
        </form>
    </div>
</div>
