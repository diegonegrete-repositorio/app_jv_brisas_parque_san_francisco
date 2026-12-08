<h1 class="mb-3"><i class="bi bi-wallet2"></i> Mis cuotas</h1>

<ul class="nav nav-pills grandes mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link <?= $pestana === 'pendientes' ? 'active' : '' ?>" href="<?= direccion('/mis-cuotas') ?>">
            Pendientes (<?= count($pendientes) ?>)
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $pestana === 'pagadas' ? 'active' : '' ?>" href="<?= direccion('/mis-cuotas?ver=pagadas') ?>">
            Pagadas (<?= count($pagadas) ?>)
        </a>
    </li>
</ul>

<?php if ($pestana === 'pendientes'): ?>

    <?php if (!$pendientes): ?>
        <div class="tarjeta text-center py-5">
            <i class="bi bi-emoji-smile fs-1 text-success"></i>
            <h2 class="h3 mt-2">¡No tiene cuotas pendientes!</h2>
            <p class="mb-0">Muchas gracias por mantenerse al día.</p>
        </div>
    <?php else: ?>
        <p class="lead">Marque las cuotas que desea pagar y presione <strong>"Pagar"</strong>.</p>

        <form method="post" action="<?= direccion('/mis-cuotas/pagar') ?>" id="form-pago">
            <?= campo_seguridad() ?>
            <button type="button" class="btn btn-outline-primary mb-3" id="marcar-todas">Marcar todas</button>

            <?php foreach ($pendientes as $cuota):
                $vencida = $cuota['vencimiento'] < date('Y-m-d'); ?>
                <label class="cuota-item">
                    <input class="form-check-input m-0" type="checkbox" name="cuotas[]" value="<?= (int) $cuota['id'] ?>"
                           data-monto="<?= (int) $cuota['monto'] ?>" checked>
                    <div>
                        <div class="periodo"><?= escapar(periodo_texto($cuota['periodo'])) ?></div>
                        <span class="etiqueta-estado <?= $vencida ? 'vencida' : 'por-vencer' ?>">
                            <?= $vencida ? 'Vencida el ' : 'Vence el ' ?><?= fecha($cuota['vencimiento']) ?>
                        </span>
                    </div>
                    <div class="monto"><?= pesos($cuota['monto']) ?></div>
                </label>
            <?php endforeach; ?>

            <div class="barra-pago">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <div class="text-body-secondary">Total a pagar</div>
                        <div class="fs-3 fw-bold" id="total-pago"><?= pesos($deuda) ?></div>
                    </div>
                    <button type="submit" class="btn boton-destacado btn-lg ms-auto" id="boton-pagar">
                        <i class="bi bi-credit-card"></i> Pagar
                    </button>
                </div>
            </div>
        </form>
    <?php endif; ?>

<?php else: ?>

    <?php if (!$pagadas): ?>
        <div class="tarjeta text-center py-5">
            <p class="mb-0 fs-5">Todavía no hay cuotas pagadas.</p>
        </div>
    <?php else: ?>
        <?php foreach ($pagadas as $cuota): ?>
            <div class="cuota-item" style="cursor:default">
                <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                <div>
                    <div class="periodo"><?= escapar(periodo_texto($cuota['periodo'])) ?></div>
                    <span class="etiqueta-estado pagada">Pagada el <?= fecha($cuota['pagada_en']) ?></span>
                </div>
                <div class="ms-auto text-end">
                    <div class="fw-bold fs-5"><?= pesos($cuota['monto']) ?></div>
                    <?php if ($cuota['pago_id']): ?>
                        <a href="<?= direccion('/comprobante/' . $cuota['pago_id']) ?>">Ver comprobante</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

<?php endif; ?>
