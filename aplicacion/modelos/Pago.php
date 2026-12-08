<?php
/**
 * Registro de pagos (lo que la directiva ve en "Registro de pagos").
 *
 * Cada pago cubre una o varias cuotas. Un pago nunca se borra:
 * si se registró por error se ANULA, queda en el historial con el
 * motivo, y sus cuotas vuelven a quedar pendientes.
 */
class Pago
{
    /** Medios de pago y cómo se muestran en pantalla. */
    public const MEDIOS = [
        'en_linea'      => 'En línea',
        'efectivo'      => 'Efectivo',
        'transferencia' => 'Transferencia',
    ];

    /**
     * Lista de pagos con filtros.
     * $filtros: desde (AAAA-MM-DD), hasta (AAAA-MM-DD), medio, estado, buscar (nombre o RUT).
     */
    public static function listar(array $filtros): array
    {
        [$condicion, $parametros] = self::condicion($filtros);
        return BaseDatos::filas(
            "SELECT pagos.*, socios.nombre, socios.rut,
                    registrador.nombre AS registrado_por_nombre,
                    anulador.nombre    AS anulado_por_nombre,
                    (SELECT COUNT(*) FROM cuotas WHERE cuotas.pago_id = pagos.id) AS cantidad_cuotas
               FROM pagos
               JOIN socios                  ON socios.id = pagos.socio_id
               LEFT JOIN socios registrador ON registrador.id = pagos.registrado_por
               LEFT JOIN socios anulador    ON anulador.id = pagos.anulado_por
              WHERE $condicion
              ORDER BY pagos.creado_en DESC, pagos.id DESC",
            $parametros
        );
    }

    /** Totales de los pagos vigentes que cumplen los filtros, separados por medio de pago. */
    public static function totales(array $filtros): array
    {
        $filtros['estado'] = 'vigente';
        [$condicion, $parametros] = self::condicion($filtros);
        $filas = BaseDatos::filas(
            "SELECT pagos.metodo, COUNT(*) AS cantidad, SUM(pagos.monto_total) AS monto
               FROM pagos JOIN socios ON socios.id = pagos.socio_id
              WHERE $condicion
              GROUP BY pagos.metodo",
            $parametros
        );

        $totales = ['cantidad' => 0, 'monto' => 0, 'por_medio' => []];
        foreach (self::MEDIOS as $medio => $texto) {
            $totales['por_medio'][$medio] = ['cantidad' => 0, 'monto' => 0];
        }
        foreach ($filas as $fila) {
            $totales['por_medio'][$fila['metodo']] = ['cantidad' => (int) $fila['cantidad'], 'monto' => (int) $fila['monto']];
            $totales['cantidad'] += (int) $fila['cantidad'];
            $totales['monto']    += (int) $fila['monto'];
        }
        return $totales;
    }

    /** Arma la parte WHERE de la consulta según los filtros elegidos. */
    private static function condicion(array $filtros): array
    {
        $condiciones = ['1 = 1'];
        $parametros  = [];

        if (!empty($filtros['desde'])) {
            $condiciones[] = 'pagos.creado_en >= ?';
            $parametros[]  = $filtros['desde'] . ' 00:00:00';
        }
        if (!empty($filtros['hasta'])) {
            $condiciones[] = 'pagos.creado_en <= ?';
            $parametros[]  = $filtros['hasta'] . ' 23:59:59';
        }
        if (!empty($filtros['medio'])) {
            $condiciones[] = 'pagos.metodo = ?';
            $parametros[]  = $filtros['medio'];
        }
        if (!empty($filtros['estado'])) {
            $condiciones[] = 'pagos.estado = ?';
            $parametros[]  = $filtros['estado'];
        }
        if (!empty($filtros['buscar'])) {
            // Busca por nombre, por N° de comprobante y, si hay números, por RUT
            $rutBuscado    = rut_limpiar($filtros['buscar']);
            $condiciones[] = "(socios.nombre LIKE ? OR pagos.codigo LIKE ? OR (? <> '' AND socios.rut LIKE ?))";
            array_push($parametros, '%' . $filtros['buscar'] . '%', '%' . $filtros['buscar'] . '%', $rutBuscado, '%' . $rutBuscado . '%');
        }
        return [implode(' AND ', $condiciones), $parametros];
    }

    /**
     * Anula un pago: lo marca como anulado (con motivo, fecha y quién lo hizo)
     * y devuelve sus cuotas al estado pendiente.
     * Se guarda una copia de las cuotas para que el comprobante siga mostrando el detalle.
     */
    public static function anular(int $pagoId, int $administradorId, string $motivo): bool
    {
        $conexion = BaseDatos::conexion();
        $conexion->beginTransaction();
        try {
            // FOR UPDATE: bloquea la fila para que dos personas no lo anulen al mismo tiempo
            $pago = BaseDatos::fila("SELECT * FROM pagos WHERE id = ? FOR UPDATE", [$pagoId]);
            if (!$pago || $pago['estado'] === 'anulado') {
                $conexion->rollBack();
                return false;
            }

            $cuotas = BaseDatos::filas('SELECT periodo, monto FROM cuotas WHERE pago_id = ? ORDER BY periodo', [$pagoId]);

            BaseDatos::consultar(
                "UPDATE pagos SET estado = 'anulado', anulado_en = NOW(), anulado_por = ?, motivo_anulacion = ?, cuotas_anuladas = ? WHERE id = ?",
                [$administradorId, $motivo, json_encode($cuotas, JSON_UNESCAPED_UNICODE), $pagoId]
            );
            BaseDatos::consultar(
                "UPDATE cuotas SET estado = 'pendiente', pago_id = NULL, pagada_en = NULL WHERE pago_id = ?",
                [$pagoId]
            );

            $conexion->commit();
            return true;
        } catch (Throwable $error) {
            $conexion->rollBack();
            throw $error;
        }
    }

    /**
     * Cuotas que muestra un comprobante.
     * Si el pago está vigente, son las cuotas pagadas con él;
     * si fue anulado, la copia que se guardó al anularlo.
     */
    public static function cuotasDelComprobante(array $pago): array
    {
        if (($pago['estado'] ?? 'vigente') === 'anulado') {
            return json_decode((string) $pago['cuotas_anuladas'], true) ?: [];
        }
        return Cuota::cuotasDelPago((int) $pago['id']);
    }

    /** Texto del medio de pago para mostrar en pantalla. */
    public static function textoMedio(?string $medio): string
    {
        return self::MEDIOS[$medio] ?? '';
    }
}
