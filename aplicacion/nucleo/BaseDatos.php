<?php
/**
 * Conexión única a MySQL usando PDO (consultas preparadas = seguras).
 */
class BaseDatos
{
    private static ?PDO $conexion = null;

    public static function conexion(): PDO
    {
        if (self::$conexion === null) {
            $baseDatos = configuracion('base_datos');
            $cadenaConexion = "mysql:host={$baseDatos['host']};port={$baseDatos['puerto']};dbname={$baseDatos['nombre']};charset={$baseDatos['charset']}";
            self::$conexion = new PDO($cadenaConexion, $baseDatos['usuario'], $baseDatos['clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            self::$conexion->exec("SET time_zone = '" . date('P') . "'");
        }
        return self::$conexion;
    }

    /** Ejecuta una consulta con parámetros y devuelve la sentencia. */
    public static function consultar(string $sql, array $parametros = []): PDOStatement
    {
        $sentencia = self::conexion()->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia;
    }

    public static function fila(string $sql, array $parametros = []): ?array
    {
        $fila = self::consultar($sql, $parametros)->fetch();
        return $fila === false ? null : $fila;
    }

    public static function filas(string $sql, array $parametros = []): array
    {
        return self::consultar($sql, $parametros)->fetchAll();
    }

    public static function valor(string $sql, array $parametros = []): mixed
    {
        return self::consultar($sql, $parametros)->fetchColumn();
    }

    public static function insertar(string $sql, array $parametros = []): int
    {
        self::consultar($sql, $parametros);
        return (int) self::conexion()->lastInsertId();
    }
}
