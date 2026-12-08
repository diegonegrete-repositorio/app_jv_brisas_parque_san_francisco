<?php
/**
 * Enrutador: recibe la dirección (ej: /mis-cuotas) y llama al
 * controlador correspondiente. Gracias a esto todas las páginas
 * pasan por publico/index.php y las direcciones quedan limpias.
 *
 * Tipos de petición del navegador:
 *   mostrar() = el navegador pide ver una página (método GET).
 *   recibir() = el navegador envía un formulario (método POST).
 *
 * Acceso por ruta:
 *   'publico'       = cualquiera
 *   'invitado'      = solo quien NO ha iniciado sesión (ej: recuperar clave)
 *   'socio'         = socios y administradores con sesión iniciada
 *   'administrador' = solo la directiva
 *   'externo'       = avisos que envía otro servidor (ej: la pasarela de pago);
 *                     no lleva código de seguridad porque no viene de un formulario.
 */
class Enrutador
{
    private array $rutas = [];

    /** Registra una página que se abre (GET). */
    public function mostrar(string $ruta, array $accion, string $acceso = 'publico'): void
    {
        $this->agregar('GET', $ruta, $accion, $acceso);
    }

    /** Registra un formulario que se envía (POST). */
    public function recibir(string $ruta, array $accion, string $acceso = 'publico'): void
    {
        $this->agregar('POST', $ruta, $accion, $acceso);
    }

    /** Ruta que acepta ambos tipos (ej: retorno desde la pasarela de pago). */
    public function mostrarYRecibir(string $ruta, array $accion, string $acceso = 'publico'): void
    {
        $this->agregar('GET', $ruta, $accion, $acceso);
        $this->agregar('POST', $ruta, $accion, $acceso);
    }

    private function agregar(string $metodo, string $ruta, array $accion, string $acceso): void
    {
        // Convierte /noticias/{id} en una expresión regular
        $patron = preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', rtrim($ruta, '/') ?: '/');
        $this->rutas[] = compact('metodo', 'patron', 'accion', 'acceso');
    }

    public function despachar(string $metodo, string $direccionPedida): void
    {
        $ruta = $this->rutaActual($direccionPedida);

        foreach ($this->rutas as $rutaRegistrada) {
            if ($rutaRegistrada['metodo'] !== $metodo || !preg_match('#^' . $rutaRegistrada['patron'] . '$#', $ruta, $coincidencias)) {
                continue;
            }

            $this->verificarAcceso($rutaRegistrada['acceso']);

            if ($metodo === 'POST' && $rutaRegistrada['acceso'] !== 'externo') {
                ProteccionFormularios::verificar();
            }

            $parametros = array_filter($coincidencias, 'is_string', ARRAY_FILTER_USE_KEY);
            // Crea el controlador y ejecuta su función, pasando los números de la dirección (ej: id)
            [$clase, $funcion] = $rutaRegistrada['accion'];
            (new $clase())->$funcion(...array_map('intval', $parametros));
            return;
        }

        http_response_code(404);
        Vista::mostrar('errores/404', ['titulo' => 'Página no encontrada']);
    }

    /** Obtiene la ruta limpia, quitando la carpeta base (ej: /App_junta_de_vecinos). */
    private function rutaActual(string $direccionPedida): string
    {
        $ruta = parse_url($direccionPedida, PHP_URL_PATH) ?? '/';
        $base = rtrim(parse_url(configuracion('aplicacion.direccion'), PHP_URL_PATH) ?? '', '/');

        if ($base !== '' && str_starts_with($ruta, $base)) {
            $ruta = substr($ruta, strlen($base));
        }
        if (str_starts_with($ruta, '/publico')) {
            $ruta = substr($ruta, 8);
        }
        $ruta = '/' . trim($ruta, '/');
        return $ruta === '/index.php' ? '/' : $ruta;
    }

    private function verificarAcceso(string $acceso): void
    {
        if ($acceso === 'invitado' && Sesion::estaConectado()) {
            redirigir('/');
        }
        if (($acceso === 'socio' || $acceso === 'administrador') && !Sesion::estaConectado()) {
            mensaje('aviso', 'Por favor, inicie sesión para continuar.');
            redirigir('/');
        }
        if ($acceso === 'administrador' && !Sesion::esAdministrador()) {
            http_response_code(403);
            Vista::mostrar('errores/403', ['titulo' => 'Acceso no permitido']);
            exit;
        }
    }
}
