<?php require __DIR__ . '/_encabezado.php'; ?>
<p><strong>Resumen de cuotas <?= $periodo ? escapar(periodo_texto($periodo)) : '(todos los meses)' ?></strong></p>
<table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="margin-bottom:20px">
    <tr>
        <td style="background:#e3f3e6;border-radius:10px">Pagado<br><strong style="font-size:22px"><?= pesos($resumen['monto_pagado'] ?? 0) ?></strong><br><?= (int) ($resumen['cantidad_pagadas'] ?? 0) ?> cuotas</td>
        <td width="12"></td>
        <td style="background:#fdf1e3;border-radius:10px">Pendiente<br><strong style="font-size:22px"><?= pesos($resumen['monto_pendiente'] ?? 0) ?></strong><br><?= (int) ($resumen['cantidad_pendientes'] ?? 0) ?> cuotas</td>
    </tr>
</table>

<?php foreach (['Cuotas pendientes' => $pendientes, 'Cuotas pagadas' => $pagadas] as $tituloTabla => $listaCuotas): ?>
    <p style="font-weight:bold;margin-top:24px"><?= $tituloTabla ?> (<?= count($listaCuotas) ?>)</p>
    <table width="100%" cellpadding="6" cellspacing="0" style="font-size:14px;border-collapse:collapse">
        <tr style="background:#e3f3e6"><th align="left">Mes</th><th align="left">Socio</th><th align="left">RUT</th><th align="right">Monto</th></tr>
        <?php foreach ($listaCuotas as $cuota): ?>
            <tr><td style="border-bottom:1px solid #d3e0d5"><?= escapar(periodo_texto($cuota['periodo'])) ?></td>
                <td style="border-bottom:1px solid #d3e0d5"><?= escapar($cuota['nombre']) ?></td>
                <td style="border-bottom:1px solid #d3e0d5"><?= escapar(rut_formato($cuota['rut'])) ?></td>
                <td style="border-bottom:1px solid #d3e0d5" align="right"><?= pesos($cuota['monto']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$listaCuotas): ?><tr><td colspan="4">Sin registros.</td></tr><?php endif; ?>
    </table>
<?php endforeach; ?>
<p style="margin-top:24px">El detalle completo se puede exportar a Excel desde la sección "Cuotas" de la app.</p>
<?php require __DIR__ . '/_pie.php'; ?>
