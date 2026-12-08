<?php
/**
 * Recordatorio amable para socios con cuotas vencidas.
 * Recibe $socio = ['nombre', 'correo', 'cuotas' => [...], 'total'].
 */
$enlace = direccion('/mis-cuotas');
require __DIR__ . '/_encabezado.php';
?>
<p>Hola <strong><?= escapar($socio['nombre']) ?></strong>:</p>
<p>Le escribimos para recordarle, con cariño, que tiene cuotas pendientes con la Junta de Vecinos.
   Sus aportes nos permiten seguir trabajando por el barrio. ¡Gracias!</p>
<table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border:2px solid #97500f;border-radius:12px;margin:20px 0">
    <tr><td colspan="2" style="background:#fdf1e3;font-weight:bold;color:#97500f">Cuotas pendientes</td></tr>
    <?php foreach ($socio['cuotas'] as $cuota): ?>
        <tr><td style="border-top:1px solid #d3e0d5">Cuota <?= escapar(periodo_texto($cuota['periodo'])) ?> <span style="color:#4a5a4d;font-size:14px">(venció el <?= fecha($cuota['vencimiento']) ?>)</span></td>
            <td style="border-top:1px solid #d3e0d5;text-align:right"><?= pesos($cuota['monto']) ?></td></tr>
    <?php endforeach; ?>
    <tr><td style="border-top:2px solid #97500f;font-weight:bold;font-size:19px">Total</td>
        <td style="border-top:2px solid #97500f;text-align:right;font-weight:bold;font-size:19px"><?= pesos($socio['total']) ?></td></tr>
</table>
<p style="text-align:center;margin:28px 0">
    <a href="<?= escapar($enlace) ?>" style="background:#1a4b20;color:#ffffff;padding:14px 26px;border-radius:12px;text-decoration:none;font-weight:bold;font-size:18px">Pagar en línea</a>
</p>
<p>También puede pagar en efectivo o por transferencia con la directiva.
   Si ya pagó, por favor no considere este mensaje.</p>
<?php require __DIR__ . '/_pie.php'; ?>
