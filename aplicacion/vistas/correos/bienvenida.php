<?php require __DIR__ . '/_encabezado.php'; ?>
<p>Hola <strong><?= escapar($nombre) ?></strong>:</p>
<p>¡Le damos la bienvenida a la app de nuestra Junta de Vecinos! Desde aquí podrá ver las noticias del barrio, revisar sus cuotas y pagarlas en línea.</p>
<p>Para ingresar use su <strong>RUT: <?= escapar($rut) ?></strong></p>
<?php if (!empty($clave)): ?>
    <p>Su clave temporal es: <strong style="font-size:20px;letter-spacing:1px"><?= escapar($clave) ?></strong><br>
    Puede cambiarla cuando quiera en la sección "Mi cuenta".</p>
    <p style="text-align:center;margin:28px 0">
        <a href="<?= escapar($enlace) ?>" style="background:#1a4b20;color:#ffffff;padding:14px 26px;border-radius:12px;text-decoration:none;font-weight:bold;font-size:18px">Ingresar a la app</a>
    </p>
<?php else: ?>
    <p>Para comenzar, cree su clave con el siguiente botón (sirve por 7 días):</p>
    <p style="text-align:center;margin:28px 0">
        <a href="<?= escapar($enlace) ?>" style="background:#1a4b20;color:#ffffff;padding:14px 26px;border-radius:12px;text-decoration:none;font-weight:bold;font-size:18px">Crear mi clave</a>
    </p>
<?php endif; ?>
<p>Si necesita ayuda, acérquese a la directiva en la sede social.</p>
<?php require __DIR__ . '/_pie.php'; ?>
