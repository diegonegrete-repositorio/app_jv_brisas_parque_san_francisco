<?php
// Mensajes de éxito, error y aviso que se muestran una sola vez
$tipos = [
    'exito' => ['success', 'check-circle-fill'],
    'error' => ['danger', 'exclamation-triangle-fill'],
    'aviso' => ['warning', 'info-circle-fill'],
];
foreach ($tipos as $tipo => [$color, $icono]):
    if ($texto = mensaje($tipo)): ?>
        <div class="alert alert-<?= $color ?> alerta-grande d-flex gap-3 align-items-start" role="<?= $tipo === 'error' ? 'alert' : 'status' ?>">
            <i class="bi bi-<?= $icono ?> fs-3"></i>
            <div><?= escapar($texto) ?></div>
        </div>
    <?php endif;
endforeach;
// Los datos del formulario anterior ya se usaron en la vista: se borran
limpiar_formulario();
