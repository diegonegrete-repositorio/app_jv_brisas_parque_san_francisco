<div class="mx-auto text-center" style="max-width:600px">
    <div class="tarjeta py-5">
        <?php if ($transaccion['estado'] === 'rechazada' || $transaccion['estado'] === 'anulada'): ?>
            <i class="bi bi-x-circle-fill text-danger" style="font-size:4rem"></i>
            <h1 class="h2 mt-3">El pago no se realizó</h1>
            <p class="lead">No se hizo ningún cobro. Puede intentarlo nuevamente.</p>
        <?php else: ?>
            <i class="bi bi-hourglass-split text-warning" style="font-size:4rem"></i>
            <h1 class="h2 mt-3">Estamos confirmando su pago</h1>
            <p class="lead">Esto puede tardar unos minutos. Cuando se confirme, le llegará el comprobante a su correo.</p>
        <?php endif; ?>
        <p class="text-body-secondary">Orden <?= escapar($transaccion['orden']) ?> · <?= pesos($transaccion['monto']) ?></p>
        <a href="<?= direccion('/mis-cuotas') ?>" class="btn btn-primary btn-lg mt-2">Volver a mis cuotas</a>
    </div>
</div>
