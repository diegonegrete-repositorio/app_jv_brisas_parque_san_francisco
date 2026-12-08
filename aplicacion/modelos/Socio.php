<?php
/**
 * Socios y administradores.
 */
class Socio
{
    public static function buscar(int $id): ?array
    {
        return BaseDatos::fila('SELECT * FROM socios WHERE id = ? AND activo = 1', [$id]);
    }

    /** Busca por correo o por RUT (así los adultos mayores pueden usar su RUT). */
    public static function buscarPorUsuario(string $usuario): ?array
    {
        $usuario = trim($usuario);
        if (str_contains($usuario, '@')) {
            return BaseDatos::fila('SELECT * FROM socios WHERE correo = ? AND activo = 1', [mb_strtolower($usuario)]);
        }
        return BaseDatos::fila('SELECT * FROM socios WHERE rut = ? AND activo = 1', [rut_limpiar($usuario)]);
    }

    /** Busca por RUT incluyendo socios desactivados. */
    public static function buscarPorRut(string $rut): ?array
    {
        return BaseDatos::fila('SELECT * FROM socios WHERE rut = ?', [rut_limpiar($rut)]);
    }

    /** Vuelve a activar a un socio que había sido eliminado. */
    public static function reactivar(int $id, array $datos): void
    {
        BaseDatos::consultar(
            'UPDATE socios SET nombre = ?, correo = ?, telefono = ?, direccion = ?, clave_cifrada = ?,
                               activo = 1, eliminado_en = NULL, fecha_ingreso = CURDATE()
              WHERE id = ?',
            [trim($datos['nombre']), $datos['correo'] ? mb_strtolower(trim($datos['correo'])) : null,
             $datos['telefono'] ?: null, $datos['direccion'] ?: null, password_hash($datos['clave'], PASSWORD_DEFAULT), $id]
        );
    }

    public static function existeCorreo(string $correo, ?int $excepto = null): bool
    {
        return (bool) BaseDatos::valor(
            'SELECT COUNT(*) FROM socios WHERE correo = ? AND id <> ?',
            [mb_strtolower($correo), $excepto ?? 0]
        );
    }

    /**
     * Lista de socios activos con búsqueda, filtro y paginación.
     * Filtros: 'todos', 'al_dia' (sin cuotas pendientes) o 'con_deuda'.
     */
    public static function listar(string $buscar = '', int $pagina = 1, int $porPagina = 25, string $filtro = 'todos'): array
    {
        [$condicion, $parametros] = self::condicionListado($buscar, $filtro);

        $total = (int) BaseDatos::valor("SELECT COUNT(*) FROM socios $condicion", $parametros);
        $desde = ($pagina - 1) * $porPagina;

        $filas = BaseDatos::filas(
            "SELECT socios.*,
                    (SELECT COUNT(*) FROM cuotas WHERE cuotas.socio_id = socios.id AND cuotas.estado = 'pendiente') AS cuotas_pendientes,
                    (SELECT COALESCE(SUM(cuotas.monto), 0) FROM cuotas WHERE cuotas.socio_id = socios.id AND cuotas.estado = 'pendiente') AS deuda
               FROM socios $condicion
              ORDER BY socios.nombre
              LIMIT $porPagina OFFSET $desde",
            $parametros
        );

        return ['filas' => $filas, 'total' => $total, 'paginas' => max(1, (int) ceil($total / $porPagina))];
    }

    /** Todos los socios activos (sin paginar) para exportar a Excel. */
    public static function listarParaExportar(string $buscar = '', string $filtro = 'todos'): array
    {
        [$condicion, $parametros] = self::condicionListado($buscar, $filtro);
        return BaseDatos::filas(
            "SELECT socios.*,
                    (SELECT COUNT(*) FROM cuotas WHERE cuotas.socio_id = socios.id AND cuotas.estado = 'pendiente') AS cuotas_pendientes,
                    (SELECT COALESCE(SUM(cuotas.monto), 0) FROM cuotas WHERE cuotas.socio_id = socios.id AND cuotas.estado = 'pendiente') AS deuda
               FROM socios $condicion
              ORDER BY socios.nombre",
            $parametros
        );
    }

    /** Arma la condición WHERE común al listado y a la exportación. */
    private static function condicionListado(string $buscar, string $filtro): array
    {
        $condicion  = 'WHERE socios.activo = 1';
        $parametros = [];
        if ($buscar !== '') {
            // Busca en nombre y correo; y en RUT solo si se escribieron números
            $rutBuscado = rut_limpiar($buscar);
            $condicion .= ' AND (socios.nombre LIKE ? OR socios.correo LIKE ? OR (? <> \'\' AND socios.rut LIKE ?))';
            $patronBusqueda = '%' . $buscar . '%';
            $parametros = [$patronBusqueda, $patronBusqueda, $rutBuscado, '%' . $rutBuscado . '%'];
        }
        $tieneDeuda = "EXISTS (SELECT 1 FROM cuotas WHERE cuotas.socio_id = socios.id AND cuotas.estado = 'pendiente')";
        if ($filtro === 'con_deuda') {
            $condicion .= " AND $tieneDeuda";
        } elseif ($filtro === 'al_dia') {
            $condicion .= " AND NOT $tieneDeuda";
        }
        return [$condicion, $parametros];
    }

    /** Socios eliminados (desactivados), del más reciente al más antiguo. */
    public static function listarEliminados(): array
    {
        return BaseDatos::filas('SELECT * FROM socios WHERE activo = 0 ORDER BY eliminado_en DESC');
    }

    /** Busca un socio por id, esté activo o eliminado. */
    public static function buscarIncluyendoEliminados(int $id): ?array
    {
        return BaseDatos::fila('SELECT * FROM socios WHERE id = ?', [$id]);
    }

    /** ¿Hay otro socio (distinto de $exceptoId) con este RUT? */
    public static function existeRutEnOtro(string $rut, int $exceptoId): bool
    {
        return (bool) BaseDatos::valor('SELECT COUNT(*) FROM socios WHERE rut = ? AND id <> ?', [rut_limpiar($rut), $exceptoId]);
    }

    /** Guarda los cambios hechos por la directiva en la ficha del socio. */
    public static function actualizar(int $id, array $datos): void
    {
        BaseDatos::consultar(
            'UPDATE socios SET rut = ?, nombre = ?, correo = ?, telefono = ?, direccion = ?, rol = ? WHERE id = ?',
            [
                rut_limpiar($datos['rut']),
                trim($datos['nombre']),
                $datos['correo'] !== '' ? mb_strtolower(trim($datos['correo'])) : null,
                $datos['telefono'] !== '' ? $datos['telefono'] : null,
                $datos['direccion'] !== '' ? $datos['direccion'] : null,
                $datos['rol'],
                $id,
            ]
        );
    }

    /** Vuelve a activar a un socio eliminado, conservando sus datos y su clave. */
    public static function reactivarSinCambios(int $id): void
    {
        BaseDatos::consultar('UPDATE socios SET activo = 1, eliminado_en = NULL WHERE id = ?', [$id]);
    }

    public static function crear(array $datos): int
    {
        return BaseDatos::insertar(
            'INSERT INTO socios (rut, nombre, correo, telefono, direccion, clave_cifrada, rol, fecha_ingreso)
             VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())',
            [
                rut_limpiar($datos['rut']),
                trim($datos['nombre']),
                $datos['correo'] ? mb_strtolower(trim($datos['correo'])) : null,
                $datos['telefono'] ?: null,
                $datos['direccion'] ?: null,
                password_hash($datos['clave'], PASSWORD_DEFAULT),
                $datos['rol'] ?? 'socio',
            ]
        );
    }

    /**
     * "Eliminar" = desactivar: el socio ya no puede ingresar ni aparece en
     * las listas, pero se conservan sus datos y su historial de pagos,
     * por si hay que reactivarlo más adelante.
     */
    public static function desactivar(int $id): void
    {
        BaseDatos::consultar('UPDATE socios SET activo = 0, eliminado_en = NOW() WHERE id = ?', [$id]);
    }

    public static function actualizarCorreo(int $id, string $correo): void
    {
        BaseDatos::consultar('UPDATE socios SET correo = ? WHERE id = ?', [mb_strtolower(trim($correo)), $id]);
    }

    public static function actualizarClave(int $id, string $clave): void
    {
        BaseDatos::consultar('UPDATE socios SET clave_cifrada = ? WHERE id = ?', [password_hash($clave, PASSWORD_DEFAULT), $id]);
    }

    public static function registrarAcceso(int $id): void
    {
        BaseDatos::consultar('UPDATE socios SET ultimo_acceso = NOW() WHERE id = ?', [$id]);
    }

    public static function contarActivos(): int
    {
        return (int) BaseDatos::valor("SELECT COUNT(*) FROM socios WHERE activo = 1 AND rol = 'socio'");
    }

    /* ---------- Recuperación de clave ---------- */

    public static function crearCodigoRecuperacion(int $socioId, int $horas = 2): string
    {
        $codigo = bin2hex(random_bytes(32));
        BaseDatos::consultar(
            'INSERT INTO recuperaciones_clave (socio_id, codigo_cifrado, expira_en) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? HOUR))',
            [$socioId, hash('sha256', $codigo), $horas]
        );
        return $codigo;
    }

    public static function buscarPorCodigo(string $codigo): ?array
    {
        return BaseDatos::fila(
            'SELECT recuperaciones_clave.id AS recuperacion_id, socios.*
               FROM recuperaciones_clave JOIN socios ON socios.id = recuperaciones_clave.socio_id
              WHERE recuperaciones_clave.codigo_cifrado = ? AND recuperaciones_clave.usado_en IS NULL AND recuperaciones_clave.expira_en > NOW() AND socios.activo = 1',
            [hash('sha256', $codigo)]
        );
    }

    public static function marcarCodigoUsado(int $recuperacionId): void
    {
        BaseDatos::consultar('UPDATE recuperaciones_clave SET usado_en = NOW() WHERE id = ?', [$recuperacionId]);
    }

    /** Socios activos que tienen correo (para avisos masivos, como una noticia nueva). */
    public static function activosConCorreo(): array
    {
        return BaseDatos::filas("SELECT id, nombre, correo FROM socios WHERE activo = 1 AND correo IS NOT NULL AND correo <> '' ORDER BY nombre");
    }
}
