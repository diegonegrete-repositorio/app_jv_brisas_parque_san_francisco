<?php
/**
 * Aviso a los socios de una noticia nueva.
 * Recibe $nombre, $noticia y $enlace.
 */
require __DIR__ . '/_encabezado.php';
?>
<p>Hola <strong><?= escapar($nombre) ?></strong>:</p>
<p>La directiva publicó una noticia en la app de la Junta de Vecinos:</p>
<div style="border-left:5px solid #1e7b34;background:#e3f3e6;border-radius:8px;padding:14px 18px;margin:20px 0">
    <div style="font-size:20px;font-weight:bold;color:#1a4b20"><?= escapar($noticia['titulo']) ?></div>
    <p style="margin:8px 0 0"><?= nl2br(escapar(mb_strimwidth($noticia['contenido'], 0, 300, '…'))) ?></p>
</div>
<p style="text-align:center;margin:28px 0">
    <a href="<?= escapar($enlace) ?>" style="background:#1a4b20;color:#ffffff;padding:14px 26px;border-radius:12px;text-decoration:none;font-weight:bold;font-size:18px">Leer la noticia completa</a>
</p>
<?php require __DIR__ . '/_pie.php'; ?>
