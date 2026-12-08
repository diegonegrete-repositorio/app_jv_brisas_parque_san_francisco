<?php
/**
 * Manejo de la sesión del usuario (socio o administrador).
 */
class Sesion
{
    public static function iniciar(array $socio): void
    {
        session_regenerate_id(true); // evita robo de sesión
        $_SESSION['socio_id'] = (int) $socio['id'];
        $_SESSION['rol']      = $socio['rol'];
        $_SESSION['nombre']   = $socio['nombre'];
    }

    public static function cerrar(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function estaConectado(): bool
    {
        return isset($_SESSION['socio_id']);
    }

    public static function idUsuario(): ?int
    {
        return $_SESSION['socio_id'] ?? null;
    }

    public static function esAdministrador(): bool
    {
        return ($_SESSION['rol'] ?? '') === 'administrador';
    }

    public static function nombre(): string
    {
        return $_SESSION['nombre'] ?? '';
    }

    /** Datos completos del usuario conectado, desde la base de datos. */
    public static function usuario(): ?array
    {
        return self::estaConectado() ? Socio::buscar(self::idUsuario()) : null;
    }
}
