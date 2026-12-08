<?php
/**
 * Intentos de pago en la pasarela (respaldo de cada operación).
 */
class Transaccion
{
    public static function crear(int $socioId, array $cuotas, string $pasarela): array
    {
        $ids   = implode(',', array_column($cuotas, 'id'));
        $monto = array_sum(array_column($cuotas, 'monto'));
        $orden = 'JV' . date('ymdHis') . strtoupper(bin2hex(random_bytes(2)));

        $id = BaseDatos::insertar(
            'INSERT INTO transacciones_pago (socio_id, orden, pasarela, cuotas_ids, monto) VALUES (?, ?, ?, ?, ?)',
            [$socioId, $orden, $pasarela, $ids, $monto]
        );
        return self::buscar($id);
    }

    public static function buscar(int $id): ?array
    {
        return BaseDatos::fila('SELECT * FROM transacciones_pago WHERE id = ?', [$id]);
    }

    public static function porCodigo(string $codigoPasarela): ?array
    {
        return BaseDatos::fila('SELECT * FROM transacciones_pago WHERE codigo_pasarela = ?', [$codigoPasarela]);
    }

    public static function guardarCodigo(int $id, string $codigoPasarela): void
    {
        BaseDatos::consultar('UPDATE transacciones_pago SET codigo_pasarela = ? WHERE id = ?', [$codigoPasarela, $id]);
    }

    /**
     * Pregunta a la pasarela el estado del pago y, si fue aprobado,
     * marca las cuotas como pagadas y envía el comprobante por correo.
     * Puede llamarse varias veces sin duplicar el pago.
     */
    public static function sincronizar(string $codigoPasarela): ?array
    {
        $transaccion = self::porCodigo($codigoPasarela);
        if (!$transaccion || $transaccion['estado'] !== 'iniciada') {
            return $transaccion; // no existe o ya fue procesada antes
        }

        $respuesta = Pasarelas::actual()->consultar($codigoPasarela);

        if ($respuesta['estado'] === 'pendiente') {
            return $transaccion;
        }
        if ($respuesta['orden'] !== null && $respuesta['orden'] !== $transaccion['orden']) {
            throw new RuntimeException('La orden informada por la pasarela no coincide.');
        }
        if (isset($respuesta['monto']) && $respuesta['monto'] !== (int) $transaccion['monto']) {
            throw new RuntimeException('El monto informado por la pasarela no coincide.');
        }

        $conexion = BaseDatos::conexion();
        // Bloqueo para que dos avisos simultáneos no registren el pago dos veces
        $conexion->beginTransaction();
        $bloqueada = BaseDatos::fila('SELECT estado FROM transacciones_pago WHERE id = ? FOR UPDATE', [$transaccion['id']]);
        if ($bloqueada['estado'] !== 'iniciada') {
            $conexion->commit();
            return self::buscar((int) $transaccion['id']);
        }

        if ($respuesta['estado'] === 'rechazada') {
            BaseDatos::consultar("UPDATE transacciones_pago SET estado = 'rechazada', respuesta = ? WHERE id = ?", [$respuesta['respuesta'], $transaccion['id']]);
            $conexion->commit();
            return self::buscar((int) $transaccion['id']);
        }

        BaseDatos::consultar("UPDATE transacciones_pago SET estado = 'aprobada', respuesta = ? WHERE id = ?", [$respuesta['respuesta'], $transaccion['id']]);
        $conexion->commit();

        $cuotas = Cuota::pendientesPorIds((int) $transaccion['socio_id'], explode(',', $transaccion['cuotas_ids']));
        if ($cuotas) {
            $pagoId = Cuota::registrarPago((int) $transaccion['socio_id'], $cuotas, 'en_linea', $respuesta['referencia']);
            BaseDatos::consultar('UPDATE transacciones_pago SET pago_id = ? WHERE id = ?', [$pagoId, $transaccion['id']]);
            ControladorCuotas::enviarComprobante($pagoId);
        }
        return self::buscar((int) $transaccion['id']);
    }
}
