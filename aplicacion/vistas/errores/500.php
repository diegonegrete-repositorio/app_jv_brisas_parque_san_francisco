<div class="text-center py-5 mx-auto" style="max-width:640px">
    <i class="bi bi-exclamation-octagon text-danger" style="font-size:4rem"></i>
    <h1 class="mt-3">Ocurrió un problema</h1>
    <p class="lead">Por favor, intente nuevamente en unos minutos. Si el problema continúa, avise a la directiva.</p>
    <?php if (!empty($detalle)): ?>
        <!-- Solo se muestra en modo desarrollo -->
        <div class="alert alert-secondary text-start"><strong>Detalle técnico:</strong> <?= escapar($detalle) ?></div>
    <?php endif; ?>
    <a href="<?= direccion('/') ?>" class="btn btn-primary btn-lg"><i class="bi bi-house-door"></i> Volver al inicio</a>
</div>
