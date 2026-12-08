<?php
/**
 * Comprobante de pago (para ver, imprimir o guardar en PDF).
 * Si el pago fue anulado, se muestra claramente como ANULADO.
 * La directiva ve además el botón para anular un pago registrado por error.
 */
$anulado = ($pago['estado'] ?? 'vigente') === 'anulado';
?>
<div class="comprobante">
    <div class="tarjeta">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="<?= recurso('imagenes/logo_junta.png') ?>" alt="Logo de la Junta de Vecinos" width="90" height="90">
            <div>
                <h1 class="h4 mb-0"><?= escapar(configuracion('aplicacion.nombre')) ?></h1>
                <small><?= escapar(configuracion('aplicacion.personalidad')) ?> · <?= escapar(configuracion('aplicacion.comuna')) ?></small>
            </div>
        </div>

        <?php if ($anulado): ?>
            <div class="sello anulado text-center p-3 mb-4">
                <div class="fs-5 fw-bold"><i class="bi bi-x-octagon-fill"></i> PAGO ANULADO</div>
                <div class="fs-2 fw-bold">Comprobante <?= escapar($pago['codigo']) ?></div>
                <div>Anulado el <?= fecha($pago['anulado_en'], true) ?><?= $pago['anulado_por_nombre'] ? ' por ' . escapar($pago['anulado_por_nombre']) : '' ?></div>
                <div>Motivo: <?= escapar($pago['motivo_anulacion']) ?></div>
            </div>
        <?php else: ?>
            <div class="sello text-center p-3 mb-4">
                <div class="text-success fs-5 fw-bold"><i class="bi bi-check-circle-fill"></i> PAGO RECIBIDO</div>
                <div class="fs-2 fw-bold">Comprobante <?= escapar($pago['codigo']) ?></div>
            </div>
        <?php endif; ?>

        <dl class="row fs-5">
            <dt class="col-sm-4">Socio</dt><dd class="col-sm-8"><?= escapar($pago['nombre']) ?></dd>
            <dt class="col-sm-4">RUT</dt><dd class="col-sm-8"><?= escapar(rut_formato($pago['rut'])) ?></dd>
            <dt class="col-sm-4">Fecha</dt><dd class="col-sm-8"><?= fecha($pago['creado_en'], true) ?></dd>
            <dt class="col-sm-4">Medio de pago</dt><dd class="col-sm-8"><?= escapar(Pago::textoMedio($pago['metodo'])) ?></dd>
            <?php if ($pago['referencia']): ?>
                <dt class="col-sm-4">Referencia</dt><dd class="col-sm-8"><?= escapar($pago['referencia']) ?></dd>
            <?php endif; ?>
        </dl>

        <table class="table">
            <thead><tr><th>Detalle</th><th class="text-end">Monto</th></tr></thead>
            <tbody>
            <?php foreach ($cuotas as $cuota): ?>
                <tr><td>Cuota <?= escapar(periodo_texto($cuota['periodo'])) ?></td><td class="text-end"><?= pesos($cuota['monto']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="fs-4"><th><?= $anulado ? 'Total (anulado)' : 'Total pagado' ?></th><th class="text-end"><?= pesos($pago['monto_total']) ?></th></tr></tfoot>
        </table>
    </div>

    <div class="d-flex flex-wrap gap-3 mt-4 no-imprimir">
        <button onclick="window.print()" class="btn btn-primary btn-lg"><i class="bi bi-printer"></i> Imprimir o guardar PDF</button>
        <?php if (Sesion::esAdministrador()): ?>
            <a href="<?= direccion('/administracion/socios/' . $pago['socio_id']) ?>" class="btn btn-outline-primary btn-lg"><i class="bi bi-person"></i> Ficha del socio</a>
            <a href="<?= direccion('/administracion/pagos') ?>" class="btn btn-outline-primary btn-lg"><i class="bi bi-journal-check"></i> Registro de pagos</a>
            <?php if (!$anulado): ?>
                <button class="btn btn-outline-danger btn-lg" data-bs-toggle="collapse" data-bs-target="#anular"><i class="bi bi-x-octagon"></i> Anular este pago</button>
            <?php endif; ?>
        <?php else: ?>
            <a href="<?= direccion('/mis-cuotas?ver=pagadas') ?>" class="btn btn-outline-primary btn-lg">Volver</a>
        <?php endif; ?>
    </div>

    <?php if (Sesion::esAdministrador() && !$anulado): ?>
        <!-- Anular: solo para pagos registrados por error. Las cuotas vuelven a quedar pendientes. -->
        <div class="collapse mt-4 no-imprimir" id="anular">
            <form method="post" action="<?= direccion('/administracion/pagos/' . $pago['id'] . '/anular') ?>" class="tarjeta borde-peligro"
                  data-confirmar="¿Anular el pago <?= escapar($pago['codigo']) ?>? Sus cuotas volverán a quedar pendientes.">
                <?= campo_seguridad() ?>
                <h2 class="h4"><i class="bi bi-exclamation-triangle"></i> Anular el pago <?= escapar($pago['codigo']) ?></h2>
                <p>Use esto solo si el pago se registró por error. El pago <strong>no se borra</strong>: queda en el registro marcado como anulado,
                   y las cuotas vuelven a quedar pendientes.</p>
                <?php if ($pago['metodo'] === 'en_linea'): ?>
                    <p class="alert alert-warning">Este pago se hizo en línea. Anularlo aquí <strong>no devuelve el dinero</strong>:
                       la devolución se hace en el sitio de la pasarela de pago.</p>
                <?php endif; ?>
                <label for="motivo" class="form-label">Motivo de la anulación</label>
                <input type="text" class="form-control mb-3" id="motivo" name="motivo" maxlength="255" required
                       placeholder="Ejemplo: se registró al socio equivocado">
                <button class="btn btn-danger btn-lg"><i class="bi bi-x-octagon"></i> Sí, anular el pago</button>
            </form>
        </div>
    <?php endif; ?>
</div>
