<?php
/**
 * Conexión con Flow.cl (https://www.flow.cl/docs/api.html)
 * Flow permite pagar con Webpay, tarjetas, transferencia y otros medios.
 *
 * Funcionamiento:
 *  1. payment/create   -> Flow entrega una URL y un token; enviamos al socio allí.
 *  2. El socio paga en Flow.
 *  3. Flow avisa a /pago/confirmacion (servidor a servidor) y devuelve
 *     al socio a /pago/retorno. En ambos casos consultamos payment/getStatus.
 *
 * IMPORTANTE: Probar primero en sandbox.flow.cl con las credenciales de
 * prueba y revisar la documentación oficial vigente antes de producción.
 * Flow necesita que la app esté publicada en internet (no funciona con localhost).
 */
class PasarelaFlow implements PasarelaPago
{
    public function __construct(private array $configuracionFlow)
    {
    }

    public function iniciar(array $transaccion, array $socio): array
    {
        $respuesta = $this->llamar('payment/create', [
            'commerceOrder'   => $transaccion['orden'],
            'subject'         => 'Cuotas Junta de Vecinos - ' . $socio['nombre'],
            'currency'        => 'CLP',
            'amount'          => (int) $transaccion['monto'],
            'correo'           => $socio['correo'] ?: configuracion('correo.directiva'),
            'urlConfirmation' => direccion('/pago/confirmacion'),
            'urlReturn'       => direccion('/pago/retorno'),
        ], 'POST');

        if (empty($respuesta['url']) || empty($respuesta['token'])) {
            throw new RuntimeException('Flow no entregó la dirección de pago: ' . json_encode($respuesta));
        }
        return ['url' => $respuesta['url'] . '?token=' . $respuesta['token'], 'codigo' => $respuesta['token']];
    }

    public function consultar(string $codigoPasarela): array
    {
        $respuesta = $this->llamar('payment/getStatus', ['token' => $codigoPasarela], 'GET');

        // Estados Flow: 1 pendiente, 2 pagada, 3 rechazada, 4 anulada
        $estado = match ((int) ($respuesta['status'] ?? 0)) {
            2       => 'aprobada',
            3, 4    => 'rechazada',
            default => 'pendiente',
        };
        return [
            'estado'     => $estado,
            'orden'      => $respuesta['commerceOrder'] ?? null,
            'monto'      => isset($respuesta['amount']) ? (int) $respuesta['amount'] : null,
            'referencia' => isset($respuesta['flowOrder']) ? 'FLOW-' . $respuesta['flowOrder'] : null,
            'respuesta'  => json_encode($respuesta),
        ];
    }

    /** Firma los parámetros (HMAC-SHA256) y llama a la API de Flow. */
    private function llamar(string $servicio, array $parametros, string $metodo): array
    {
        $parametros['apiKey'] = $this->cfg['clave_api'];
        ksort($parametros);
        $aFirmar = '';
        foreach ($parametros as $clave => $valor) {
            $aFirmar .= $clave . $valor;
        }
        $parametros['s'] = hash_hmac('sha256', $aFirmar, $this->cfg['clave_secreta']);

        $direccionServicio = rtrim($this->cfg['direccion_api'], '/') . '/' . $servicio;
        $conexionCurl = curl_init();
        if ($metodo === 'GET') {
            curl_setopt($conexionCurl, CURLOPT_URL, $direccionServicio . '?' . http_build_query($parametros));
        } else {
            curl_setopt($conexionCurl, CURLOPT_URL, $direccionServicio);
            curl_setopt($conexionCurl, CURLOPT_POST, true);
            curl_setopt($conexionCurl, CURLOPT_POSTFIELDS, http_build_query($parametros));
        }
        curl_setopt_array($conexionCurl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20]);
        $cuerpo = curl_exec($conexionCurl);
        $codigo = curl_getinfo($conexionCurl, CURLINFO_HTTP_CODE);
        $error  = curl_error($conexionCurl);
        curl_close($conexionCurl);

        if ($cuerpo === false) {
            throw new RuntimeException("No se pudo conectar con Flow: $error");
        }
        $datos = json_decode($cuerpo, true) ?? [];
        if ($codigo >= 400) {
            throw new RuntimeException("Flow respondió error $codigo: " . ($datos['message'] ?? $cuerpo));
        }
        return $datos;
    }
}
