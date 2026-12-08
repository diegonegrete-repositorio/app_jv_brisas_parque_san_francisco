<?php
/**
 * PUNTO DE ENTRADA ÚNICO ("front controller")
 * Todas las visitas pasan por aquí gracias al archivo .htaccess.
 * Así la app se abre directamente en la raíz del dominio
 * (ej: https://jvbparquesanfrancisco.cl) con direcciones limpias.
 */
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/aplicacion/arranque.php';

$enrutador = new Enrutador();
require BASE_PATH . '/aplicacion/rutas.php';

try {
    $enrutador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    Vista::mostrar('errores/500', [
        'titulo'  => 'Ocurrió un problema',
        'detalle' => configuracion('aplicacion.modo_desarrollo') ? $error->getMessage() . ' (' . basename($error->getFile()) . ':' . $error->getLine() . ')' : null,
    ]);
}
