<?php require __DIR__ . '/_encabezado.php'; ?>
<p>Hola <strong><?= escapar($pago['nombre']) ?></strong>:</p>
<p>Recibimos su pago. ¡Muchas gracias por su aporte a la Junta de Vecinos!</p>
<table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border:2px dashed #1a4b20;border-radius:12px;margin:20px 0">
    <tr><td colspan="2" style="text-align:center;font-size:20px;font-weight:bold;color:#1a4b20">Comprobante <?= escapar($pago['codigo']) ?></td></tr>
    <tr><td>RUT</td><td style="text-align:right"><?= escapar(rut_formato($pago['rut'])) ?></td></tr>
    <tr><td>Fecha</td><td style="text-align:right"><?= fecha($pago['creado_en'], true) ?></td></tr>
    <tr><td>Medio de pago</td><td style="text-align:right"><?= escapar(Pago::textoMedio($pago['metodo'])) ?></td></tr>
    <?php if ($pago['referencia']): ?>
        <tr><td>Referencia</td><td style="text-align:right"><?= escapar($pago['referencia']) ?></td></tr>
    <?php endif; ?>
    <?php foreach ($cuotas as $cuota): ?>
        <tr><td style="border-top:1px solid #d3e0d5">Cuota <?= escapar(periodo_texto($cuota['periodo'])) ?></td>
            <td style="border-top:1px solid #d3e0d5;text-align:right"><?= pesos($cuota['monto']) ?></td></tr>
    <?php endforeach; ?>
    <tr><td style="border-top:2px solid #1a4b20;font-weight:bold;font-size:19px">Total pagado</td>
        <td style="border-top:2px solid #1a4b20;text-align:right;font-weight:bold;font-size:19px"><?= pesos($pago['monto_total']) ?></td></tr>
</table>
<p>Puede ver o imprimir este comprobante en cualquier momento en la sección "Mis cuotas" de la app.</p>
<?php require __DIR__ . '/_pie.php'; ?>
