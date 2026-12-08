<div class="mx-auto" style="max-width:640px">
    <h1 class="mb-3"><i class="bi bi-credit-card"></i> Confirmar pago</h1>
    <p class="lead">Revise el detalle antes de continuar.</p>

    <div class="tarjeta mb-4">
        <table class="table mb-0">
            <tbody>
            <?php foreach ($cuotas as $cuota): ?>
                <tr>
                    <td>Cuota <?= escapar(periodo_texto($cuota['periodo'])) ?></td>
                    <td class="text-end"><?= pesos($cuota['monto']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fs-4">
                    <th>Total</th>
                    <th class="text-end"><?= pesos($total) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <form method="post" action="<?= direccion('/pago/iniciar') ?>">
        <?= campo_seguridad() ?>
        <?php foreach ($cuotas as $cuota): ?>
            <input type="hidden" name="cuotas[]" value="<?= (int) $cuota['id'] ?>">
        <?php endforeach; ?>

        <?php if (configuracion('pagos.pasarela') === 'simulada'): ?>
            <div class="alert alert-warning"><i class="bi bi-cone-striped"></i> Modo de prueba: no se cobrará dinero real.</div>
        <?php else: ?>
            <p><i class="bi bi-shield-check text-success"></i> Será dirigido a una página de pago segura (tarjeta de débito, crédito o transferencia).</p>
        <?php endif; ?>

        <div class="d-grid gap-3">
            <button class="btn boton-destacado btn-lg"><i class="bi bi-lock-fill"></i> Ir a pagar <?= pesos($total) ?></button>
            <a href="<?= direccion('/mis-cuotas') ?>" class="btn btn-outline-secondary">Volver</a>
        </div>
    </form>
</div>
