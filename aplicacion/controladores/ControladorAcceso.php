<?php
/**
 * Iniciar sesión, cerrar sesión y recuperar clave.
 */
class ControladorAcceso
{
    private const MAX_INTENTOS = 5;
    private const BLOQUEO_MINUTOS = 10;

    public function ingresar(): void
    {
        $usuario = trim($_POST['usuario'] ?? '');
        $clave   = $_POST['clave'] ?? '';
        guardar_formulario(['usuario' => $usuario]);

        // Bloqueo simple tras varios intentos fallidos
        $intentos = $_SESSION['_intentos'] ?? ['n' => 0, 'hasta' => 0];
        if ($intentos['hasta'] > time()) {
            mensaje('error', 'Demasiados intentos. Espere ' . self::BLOQUEO_MINUTOS . ' minutos e intente nuevamente.');
            redirigir('/');
        }

        $socio = $usuario !== '' ? Socio::buscarPorUsuario($usuario) : null;

        if (!$socio || !password_verify($clave, $socio['clave_cifrada'])) {
            $intentos['n']++;
            if ($intentos['n'] >= self::MAX_INTENTOS) {
                $intentos = ['n' => 0, 'hasta' => time() + self::BLOQUEO_MINUTOS * 60];
            }
            $_SESSION['_intentos'] = $intentos;
            mensaje('error', 'El RUT/correo o la clave no son correctos. Revise e intente otra vez.');
            redirigir('/');
        }

        unset($_SESSION['_intentos']);
        limpiar_formulario();
        Sesion::iniciar($socio);
        Socio::registrarAcceso((int) $socio['id']);
        mensaje('exito', '¡Hola, ' . explode(' ', $socio['nombre'])[0] . '! Bienvenido(a).');
        redirigir('/');
    }

    public function salir(): void
    {
        Sesion::cerrar();
        mensaje('exito', 'Cerró su sesión correctamente. ¡Hasta pronto!');
        redirigir('/');
    }

    /* ---------- Recuperar clave ---------- */

    public function formularioRecuperar(): void
    {
        Vista::mostrar('acceso/recuperar', ['titulo' => 'Recuperar clave']);
    }

    public function enviarRecuperacion(): void
    {
        $usuario = trim($_POST['usuario'] ?? '');
        $socio = $usuario !== '' ? Socio::buscarPorUsuario($usuario) : null;

        // Por seguridad se muestra siempre el mismo mensaje.
        $mensaje = 'Si los datos están registrados y tienen correo, le enviamos un enlace para crear una nueva clave. '
                 . 'Revise su correo (también la carpeta de spam). Si no tiene correo, acérquese a la directiva.';

        if ($socio && $socio['correo']) {
            $codigo = Socio::crearCodigoRecuperacion((int) $socio['id']);
            Correo::enviar($socio['correo'], 'Recuperar su clave', 'recuperar_clave', [
                'nombre' => $socio['nombre'],
                'enlace' => direccion('/nueva-clave?codigo=' . $codigo),
            ]);
        }

        mensaje('exito', $mensaje);
        redirigir('/');
    }

    public function formularioNuevaClave(): void
    {
        $codigo = $_GET['codigo'] ?? '';
        if (!is_string($codigo) || !Socio::buscarPorCodigo($codigo)) {
            mensaje('error', 'El enlace no es válido o ya expiró. Solicite uno nuevo.');
            redirigir('/recuperar-clave');
        }
        Vista::mostrar('acceso/nueva_clave', ['titulo' => 'Crear nueva clave', 'codigo' => $codigo]);
    }

    public function guardarNuevaClave(): void
    {
        $codigo = (string) ($_POST['codigo'] ?? '');
        $socio = Socio::buscarPorCodigo($codigo);
        if (!$socio) {
            mensaje('error', 'El enlace no es válido o ya expiró. Solicite uno nuevo.');
            redirigir('/recuperar-clave');
        }

        $error = ControladorCuenta::validarClave($_POST['clave'] ?? '', $_POST['clave_repetida'] ?? '');
        if ($error) {
            mensaje('error', $error);
            redirigir('/nueva-clave?codigo=' . urlencode($codigo));
        }

        Socio::actualizarClave((int) $socio['id'], $_POST['clave']);
        Socio::marcarCodigoUsado((int) $socio['recuperacion_id']);
        mensaje('exito', 'Su nueva clave fue guardada. Ya puede ingresar.');
        redirigir('/');
    }
}
