<?php
/**
 * Protección CSRF: cada formulario lleva un código secreto para que
 * otro sitio web no pueda enviar formularios a nombre del usuario.
 */
class ProteccionFormularios
{
    public static function codigo(): string
    {
        if (empty($_SESSION['_codigo_formulario'])) {
            $_SESSION['_codigo_formulario'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_codigo_formulario'];
    }

    public static function campo(): string
    {
        return '<input type="hidden" name="_codigo_formulario" value="' . self::codigo() . '">';
    }

    public static function verificar(): void
    {
        // Si se subió un archivo más grande que lo que permite el servidor (post_max_size),
        // PHP descarta todo el formulario: se avisa con un mensaje claro.
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            mensaje('error', 'El archivo es demasiado grande para el servidor. Intente con uno más liviano.');
            redirigir($_SERVER['HTTP_REFERER'] ?? direccion('/'), true);
        }

        $enviado = $_POST['_codigo_formulario'] ?? '';
        if (!is_string($enviado) || !hash_equals(self::codigo(), $enviado)) {
            http_response_code(419);
            mensaje('error', 'La página estuvo abierta mucho tiempo. Por favor, intente nuevamente.');
            redirigir($_SERVER['HTTP_REFERER'] ?? direccion('/'), true);
        }
    }
}
