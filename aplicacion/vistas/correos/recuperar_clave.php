<?php require __DIR__ . '/_encabezado.php'; ?>
<p>Hola <strong><?= escapar($nombre) ?></strong>:</p>
<p>Recibimos una solicitud para crear una nueva clave en la app de la Junta de Vecinos.</p>
<p style="text-align:center;margin:28px 0">
    <a href="<?= escapar($enlace) ?>" style="background:#1a4b20;color:#ffffff;padding:14px 26px;border-radius:12px;text-decoration:none;font-weight:bold;font-size:18px">Crear mi nueva clave</a>
</p>
<p>Este enlace sirve por <strong>2 horas</strong>. Si usted no lo pidió, puede ignorar este correo.</p>
<?php require __DIR__ . '/_pie.php'; ?>
