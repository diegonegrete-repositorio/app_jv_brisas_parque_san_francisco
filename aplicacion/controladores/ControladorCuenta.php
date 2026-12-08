<?php
/**
 * Mi cuenta: actualizar correo electrónico y cambiar clave.
 */
class ControladorCuenta
{
    public function mostrar(): void
    {
        Vista::mostrar('socio/cuenta', ['titulo' => 'Mi cuenta', 'socio' => Sesion::usuario()]);
    }

    public function actualizarCorreo(): void
    {
        $correo = trim($_POST['correo'] ?? '');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            mensaje('error', 'El correo escrito no es válido. Ejemplo: nombre@gmail.com');
            redirigir('/mi-cuenta');
        }
        if (Socio::existeCorreo($correo, Sesion::idUsuario())) {
            mensaje('error', 'Ese correo ya está registrado por otro socio.');
            redirigir('/mi-cuenta');
        }

        Socio::actualizarCorreo(Sesion::idUsuario(), $correo);
        mensaje('exito', 'Su correo fue actualizado correctamente.');
        redirigir('/mi-cuenta');
    }

    public function actualizarClave(): void
    {
        $socio = Sesion::usuario();
        if (!password_verify($_POST['actual'] ?? '', $socio['clave_cifrada'])) {
            mensaje('error', 'La clave actual no es correcta.');
            redirigir('/mi-cuenta');
        }

        $error = self::validarClave($_POST['clave'] ?? '', $_POST['clave_repetida'] ?? '');
        if ($error) {
            mensaje('error', $error);
            redirigir('/mi-cuenta');
        }

        Socio::actualizarClave(Sesion::idUsuario(), $_POST['clave']);
        mensaje('exito', 'Su clave fue cambiada correctamente.');
        redirigir('/mi-cuenta');
    }

    /** Reglas simples de clave, pensadas para que sea fácil de recordar. */
    public static function validarClave(string $clave, string $repetida): ?string
    {
        if (mb_strlen($clave) < 6) {
            return 'La clave debe tener al menos 6 caracteres.';
        }
        if ($clave !== $repetida) {
            return 'Las dos claves escritas no son iguales.';
        }
        return null;
    }
}
