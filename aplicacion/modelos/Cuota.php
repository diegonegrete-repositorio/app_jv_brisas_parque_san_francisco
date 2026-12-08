<?php
/**
 * Cuotas mensuales y pagos.
 */
class Cuota
{
    /** Cuotas de un socio según estado ('pendiente' o 'pagada'). */
    public static function delSocio(int $socioId, string $estado): array
    {
        $orden = $estado === 'pendiente' ? 'ASC' : 'DESC';
        return BaseDatos::filas(
            "SELECT cuotas.*, pagos.codigo AS comprobante, pagos.metodo
               FROM cuotas LEFT JOIN pagos ON pagos.id = cuotas.pago_id
              WHERE cuotas.socio_id = ? AND cuotas.estado = ?
              ORDER BY cuotas.periodo $orden",
            [$socioId, $estado]
        );
    }

    /** Obtiene cuotas pendientes específicas de un socio (para pagarlas). */
    public static function pendientesPorIds(int $socioId, array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $marcas = implode(',', array_fill(0, count($ids), '?'));
        return BaseDatos::filas(
            "SELECT * FROM cuotas WHERE socio_id = ? AND estado = 'pendiente' AND id IN ($marcas) ORDER BY periodo",
            array_merge([$socioId], $ids)
        );
    }

    /**
     * Registra un pago y marca las cuotas como pagadas.
     * Usa una transacción: o se guarda todo, o no se guarda nada.
     */
    public static function registrarPago(int $socioId, array $cuotas, string $metodo, ?string $referencia = null, ?int $registradoPor = null): int
    {
        $conexion = BaseDatos::conexion();
        $conexion->beginTransaction();
        try {
            $total = array_sum(array_column($cuotas, 'monto'));
            $pagoId = BaseDatos::insertar(
                'INSERT INTO pagos (socio_id, monto_total, metodo, codigo, referencia, registrado_por) VALUES (?, ?, ?, ?, ?, ?)',
                [$socioId, $total, $metodo, 'TMP-' . bin2hex(random_bytes(6)), $referencia, $registradoPor]
            );
            BaseDatos::consultar('UPDATE pagos SET codigo = ? WHERE id = ?', [sprintf('JV-%06d', $pagoId), $pagoId]);

            $sentencia = $conexion->prepare("UPDATE cuotas SET estado = 'pagada', pago_id = ?, pagada_en = NOW() WHERE id = ? AND estado = 'pendiente'");
            foreach ($cuotas as $cuota) {
                $sentencia->execute([$pagoId, $cuota['id']]);
            }
            $conexion->commit();
            return $pagoId;
        } catch (Throwable $error) {
            $conexion->rollBack();
            throw $error;
        }
    }

    /** Pagos de un socio, del más reciente al más antiguo. */
    public static function pagosDelSocio(int $socioId): array
    {
        return BaseDatos::filas(
            'SELECT pagos.*, (SELECT COUNT(*) FROM cuotas WHERE cuotas.pago_id = pagos.id) AS cantidad_cuotas
               FROM pagos WHERE pagos.socio_id = ? ORDER BY pagos.creado_en DESC',
            [$socioId]
        );
    }

    public static function pago(int $pagoId): ?array
    {
        return BaseDatos::fila(
            'SELECT pagos.*, socios.nombre, socios.rut, socios.correo, anulador.nombre AS anulado_por_nombre
               FROM pagos
               JOIN socios               ON socios.id = pagos.socio_id
               LEFT JOIN socios anulador ON anulador.id = pagos.anulado_por
              WHERE pagos.id = ?',
            [$pagoId]
        );
    }

    public static function cuotasDelPago(int $pagoId): array
    {
        return BaseDatos::filas('SELECT * FROM cuotas WHERE pago_id = ? ORDER BY periodo', [$pagoId]);
    }

    /* ---------- Administración ---------- */

    /** Detalle de cuotas para el administrador, con filtro por estado y período. */
    public static function detalle(string $estado, string $periodo = '', string $buscar = ''): array
    {
        $sql = "SELECT cuotas.*, socios.nombre, socios.rut, socios.correo, socios.telefono, pagos.codigo AS comprobante, pagos.metodo
                  FROM cuotas
                  JOIN socios ON socios.id = cuotas.socio_id
                  LEFT JOIN pagos ON pagos.id = cuotas.pago_id
                 WHERE cuotas.estado = ? AND socios.activo = 1";
        $parametros = [$estado];
        if ($periodo !== '') {
            $sql .= ' AND cuotas.periodo = ?';
            $parametros[] = $periodo;
        }
        if ($buscar !== '') {
            // Busca por nombre; y por RUT solo si se escribieron números
            $rutBuscado = rut_limpiar($buscar);
            $sql .= ' AND (socios.nombre LIKE ? OR (? <> \'\' AND socios.rut LIKE ?))';
            $parametros[] = "%$buscar%";
            $parametros[] = $rutBuscado;
            $parametros[] = '%' . $rutBuscado . '%';
        }
        $sql .= ' ORDER BY cuotas.periodo DESC, socios.nombre';
        return BaseDatos::filas($sql, $parametros);
    }

    public static function periodos(): array
    {
        return BaseDatos::consultar('SELECT DISTINCT periodo FROM cuotas ORDER BY periodo DESC')->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Resumen para el panel: totales recaudados y pendientes. */
    public static function resumen(?string $periodo = null): array
    {
        $filtro = $periodo ? 'AND cuotas.periodo = ?' : '';
        $parametros = $periodo ? [$periodo] : [];
        $fila = BaseDatos::fila(
            "SELECT
                SUM(cuotas.estado = 'pagada')                            AS cantidad_pagadas,
                SUM(cuotas.estado = 'pendiente')                         AS cantidad_pendientes,
                COALESCE(SUM(CASE WHEN cuotas.estado = 'pagada' THEN cuotas.monto END), 0)    AS monto_pagado,
                COALESCE(SUM(CASE WHEN cuotas.estado = 'pendiente' THEN cuotas.monto END), 0) AS monto_pendiente
               FROM cuotas JOIN socios ON socios.id = cuotas.socio_id
              WHERE socios.activo = 1 $filtro",
            $parametros
        );
        return array_map('intval', $fila ?? []);
    }

    /** Crea la cuota del período para todos los socios activos que no la tengan. */
    public static function generarPeriodo(string $periodo, int $monto, int $diaVencimiento): int
    {
        $vencimiento = sprintf('%s-%02d', $periodo, min($diaVencimiento, 28));
        $sentencia = BaseDatos::consultar(
            "INSERT IGNORE INTO cuotas (socio_id, periodo, monto, vencimiento)
             SELECT id, ?, ?, ? FROM socios WHERE activo = 1 AND rol = 'socio'",
            [$periodo, $monto, $vencimiento]
        );
        return $sentencia->rowCount();
    }

    public static function buscar(int $id): ?array
    {
        return BaseDatos::fila('SELECT * FROM cuotas WHERE id = ?', [$id]);
    }

    /**
     * Elimina una cuota PENDIENTE (por ejemplo, un socio exento ese mes
     * o una cuota creada por error). Las cuotas pagadas no se pueden eliminar:
     * primero hay que anular el pago.
     */
    public static function eliminarPendiente(int $id): bool
    {
        return BaseDatos::consultar("DELETE FROM cuotas WHERE id = ? AND estado = 'pendiente'", [$id])->rowCount() === 1;
    }

    /**
     * Socios activos que deben al menos una cuota ya vencida,
     * con el detalle de lo que deben. Se usa para el recordatorio de deuda.
     */
    public static function sociosConDeuda(): array
    {
        $filas = BaseDatos::filas(
            "SELECT socios.id AS socio_id, socios.nombre, socios.correo, cuotas.periodo, cuotas.monto, cuotas.vencimiento
               FROM cuotas JOIN socios ON socios.id = cuotas.socio_id
              WHERE cuotas.estado = 'pendiente' AND cuotas.vencimiento < CURDATE() AND socios.activo = 1
              ORDER BY socios.nombre, cuotas.periodo"
        );

        // Agrupa las cuotas por socio
        $socios = [];
        foreach ($filas as $fila) {
            $id = $fila['socio_id'];
            $socios[$id] ??= ['nombre' => $fila['nombre'], 'correo' => $fila['correo'], 'cuotas' => [], 'total' => 0];
            $socios[$id]['cuotas'][] = ['periodo' => $fila['periodo'], 'monto' => $fila['monto'], 'vencimiento' => $fila['vencimiento']];
            $socios[$id]['total']   += (int) $fila['monto'];
        }
        return $socios;
    }
}
