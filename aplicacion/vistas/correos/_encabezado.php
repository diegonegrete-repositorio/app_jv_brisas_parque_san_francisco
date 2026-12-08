<?php
/**
 * Parte superior común de todos los correos.
 * Los correos usan estilos escritos dentro de cada etiqueta (style="...")
 * porque muchos programas de correo ignoran las hojas de estilo.
 */
?>
<!DOCTYPE html>
<html lang="es-CL">
<head><meta charset="UTF-8"><title><?= escapar($asunto) ?></title></head>
<body style="margin:0;background:#f4f8f3;font-family:Arial,Helvetica,sans-serif;font-size:17px;color:#1b2a1e;line-height:1.6">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f8f3;padding:24px 0">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #d3e0d5">
<tr><td style="background:#1a4b20;color:#ffffff;padding:20px 28px">
    <div style="font-size:20px;font-weight:bold">Junta de Vecinos Brisas del Parque</div>
    <div style="font-size:14px;opacity:.9">San Francisco · <?= escapar(configuracion('aplicacion.comuna')) ?></div>
</td></tr>
<tr><td style="padding:28px">
