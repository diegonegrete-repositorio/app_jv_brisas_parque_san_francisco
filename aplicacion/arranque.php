<?php
/**
 * Arranque de la aplicación: carga configuración, sesión,
 * clases y funciones de ayuda. Lo usa publico/index.php.
 */
declare(strict_types=1);

// La configuración real (con claves) no se sube a GitHub.
// Si falta, se crea copiando configuracion.ejemplo.php con el nombre configuracion.php.
$archivoConfiguracion = BASE_PATH . '/aplicacion/configuracion/configuracion.php';
if (!is_file($archivoConfiguracion)) {
    http_response_code(500);
    exit('Falta el archivo aplicacion/configuracion/configuracion.php. Copie configuracion.ejemplo.php, '
       . 'cámbiele el nombre a configuracion.php y complete sus datos.');
}
$configuracion = require $archivoConfiguracion;

date_default_timezone_set($configuracion['aplicacion']['zona_horaria']);

// Mostrar errores solo en modo desarrollo
ini_set('display_errors', $configuracion['aplicacion']['modo_desarrollo'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/almacenamiento/registros/errores-php.log');
error_reporting(E_ALL);

// Carga automática de clases (núcleo, controladores, modelos, servicios)
spl_autoload_register(function (string $clase): void {
    foreach (['nucleo', 'controladores', 'modelos', 'servicios'] as $carpeta) {
        $archivo = BASE_PATH . "/aplicacion/$carpeta/$clase.php";
        if (is_file($archivo)) {
            require $archivo;
            return;
        }
    }
});

require BASE_PATH . '/aplicacion/nucleo/funciones.php';

Configuracion::cargar($configuracion);

// Sesión segura
session_name('jv_sesion');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => str_starts_with(configuracion('aplicacion.direccion'), 'https://'),
]);
session_start();
