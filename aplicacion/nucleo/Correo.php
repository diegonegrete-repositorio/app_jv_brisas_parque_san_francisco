<?php
/**
 * Envío de correos.
 * - Modo 'archivo': guarda el correo en almacenamiento/correos/ (para pruebas en XAMPP).
 * - Modo 'enviar': usa mail() de PHP (hosting).
 * Para producción se recomienda cambiar a PHPMailer + SMTP (ver guía).
 */
class Correo
{
    public static function enviar(string $para, string $asunto, string $vista, array $datos = []): bool
    {
        $datos['asunto'] = $asunto;
        $html = Vista::texto("correos/$vista", $datos);

        if (configuracion('correo.modo') === 'enviar') {
            $remitente = sprintf('%s <%s>', configuracion('correo.nombre_remitente'), configuracion('correo.remitente'));
            $cabeceras = [
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                "From: $remitente",
            ];
            $asuntoCodificado = '=?UTF-8?B?' . base64_encode($asunto) . '?=';
            return mail($para, $asuntoCodificado, $html, implode("\r\n", $cabeceras));
        }

        // Modo archivo: guardar como archivo para revisarlo en el navegador
        // Se agregan letras al azar para que dos correos del mismo segundo no se sobrescriban
        $nombre = date('Y-m-d_His') . '_' . preg_replace('/[^a-z0-9]+/i', '-', $para) . '_' . bin2hex(random_bytes(3)) . '.html';
        $cabecera = "<!-- Para: $para | Asunto: $asunto -->\n";
        return (bool) file_put_contents(BASE_PATH . "/almacenamiento/correos/$nombre", $cabecera . $html);
    }
}
