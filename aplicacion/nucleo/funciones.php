<?php
/**
 * Funciones de ayuda usadas en toda la app.
 */

/** Lee un valor de configuración: configuracion('aplicacion.nombre') */
function configuracion(string $clave, mixed $porDefecto = null): mixed
{
    return Configuracion::obtener($clave, $porDefecto);
}

/** Escapa texto para mostrarlo en HTML de forma segura (evita XSS). */
function escapar(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Arma una dirección interna: direccion('/mis-cuotas') */
function direccion(string $ruta = '/'): string
{
    return rtrim(configuracion('aplicacion.direccion'), '/') . '/' . ltrim($ruta, '/');
}

/**
 * Etiquetas <link> de los estilos de una página.
 * Primero los comunes (publico/recursos/estilos/base/, en orden 1, 2, 3, 4)
 * y después el propio de la página: paginas/<misma ruta que la vista>.css
 * Ejemplo: la vista administracion/socios/ficha usa paginas/administracion/socios/ficha.css
 */
function hojas_de_estilo(string $vista): string
{
    $carpeta = BASE_PATH . '/publico/recursos/estilos/';
    $archivos = glob($carpeta . 'base/*.css') ?: [];
    sort($archivos);
    if (is_file($carpeta . "paginas/$vista.css")) {
        $archivos[] = $carpeta . "paginas/$vista.css";
    }

    $etiquetas = '';
    foreach ($archivos as $archivo) {
        $ruta = 'estilos/' . substr($archivo, strlen($carpeta));
        $etiquetas .= '    <link rel="stylesheet" href="' . escapar(recurso($ruta)) . "\">\n";
    }
    return $etiquetas;
}

/** Dirección a un archivo de publico/recursos */
function recurso(string $ruta): string
{
    $archivo = BASE_PATH . '/publico/recursos/' . ltrim($ruta, '/');
    $version = is_file($archivo) ? filemtime($archivo) : 1; // evita caché antigua
    return direccion('recursos/' . ltrim($ruta, '/')) . '?v=' . $version;
}

function redirigir(string $ruta, bool $absoluta = false): never
{
    header('Location: ' . ($absoluta ? $ruta : direccion($ruta)));
    exit;
}

/** Mensajes que se muestran una vez (éxito, error, aviso). */
function mensaje(string $tipo, ?string $mensaje = null): ?string
{
    if ($mensaje !== null) {
        $_SESSION['_mensajes'][$tipo] = $mensaje;
        return null;
    }
    $texto = $_SESSION['_mensajes'][$tipo] ?? null;
    unset($_SESSION['_mensajes'][$tipo]);
    return $texto;
}

/** Guarda lo escrito en un formulario para no perderlo si hay error. */
function guardar_formulario(array $datos): void
{
    $_SESSION['_formulario'] = $datos;
}

function valor_anterior(string $campo, string $porDefecto = ''): string
{
    return escapar($_SESSION['_formulario'][$campo] ?? $porDefecto);
}

function limpiar_formulario(): void
{
    unset($_SESSION['_formulario']);
}

function campo_seguridad(): string
{
    return ProteccionFormularios::campo();
}

/** Marca como activo el enlace del menú de la página actual. */
function activo(string $ruta): string
{
    $actual = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '',
        strlen(rtrim(parse_url(configuracion('aplicacion.direccion'), PHP_URL_PATH) ?? '', '/'))), '/');
    $coincide = $ruta === '/' ? $actual === '/' : str_starts_with($actual, $ruta);
    return $coincide ? 'active" aria-current="page' : '';
}

/* ---------------- RUT chileno ---------------- */

/** Deja el RUT sin puntos ni guion y en mayúscula: 12345678K */
function rut_limpiar(string $rut): string
{
    return strtoupper(preg_replace('/[^0-9kK]/', '', $rut));
}

/** Valida el dígito verificador (módulo 11). */
function rut_valido(string $rut): bool
{
    $rut = rut_limpiar($rut);
    if (strlen($rut) < 8 || strlen($rut) > 9) {
        return false;
    }
    $cuerpo = substr($rut, 0, -1);
    $digitoVerificador     = substr($rut, -1);
    $suma = 0;
    $factor = 2;
    for ($posicion = strlen($cuerpo) - 1; $posicion >= 0; $posicion--) {
        $suma += (int) $cuerpo[$posicion] * $factor;
        $factor = $factor === 7 ? 2 : $factor + 1;
    }
    $resto = 11 - ($suma % 11);
    $esperado = match ($resto) { 11 => '0', 10 => 'K', default => (string) $resto };
    return $digitoVerificador === $esperado;
}

/** Formato chileno: 12.345.678-K */
function rut_formato(string $rut): string
{
    $rut = rut_limpiar($rut);
    if (strlen($rut) < 2) {
        return $rut;
    }
    return number_format((int) substr($rut, 0, -1), 0, '', '.') . '-' . substr($rut, -1);
}

/* ---------------- Formatos ---------------- */

function pesos(int|float|string $monto): string
{
    return '$' . number_format((float) $monto, 0, ',', '.');
}

function fecha(?string $fecha, bool $conHora = false): string
{
    if (!$fecha) {
        return '—';
    }
    return date($conHora ? 'd/m/Y H:i' : 'd/m/Y', strtotime($fecha));
}

/** '2026-03' => 'Marzo 2026' */
function periodo_texto(string $periodo): string
{
    $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
              'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    [$anio, $mes] = explode('-', $periodo);
    return $meses[(int) $mes - 1] . ' ' . $anio;
}

/** Convierte un enlace de YouTube en dirección para insertar (embed). */
function enlace_video_youtube(?string $enlace): ?string
{
    if (!$enlace) {
        return null;
    }
    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $enlace, $coincidencias)) {
        return 'https://www.youtube-nocookie.com/embed/' . $coincidencias[1];
    }
    return null;
}

/** Inicial(es) del nombre para el avatar: "María Pérez" => "MP" */
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre));
    $letras = mb_substr($partes[0] ?? '', 0, 1) . mb_substr($partes[1] ?? '', 0, 1);
    return mb_strtoupper($letras);
}
