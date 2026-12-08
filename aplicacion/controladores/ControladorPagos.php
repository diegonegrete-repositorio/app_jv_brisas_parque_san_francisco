<?php
/**
 * Pago en línea de cuotas a través de la pasarela configurada.
 *
 *   /mis-cuotas  --(elige cuotas)-->  /mis-cuotas/pagar (confirmar)
 *     --> /pago/iniciar --> pasarela (Flow o simulada)
 *     --> /pago/retorno --> /pago/resultado/{id} (comprobante)
 *   En paralelo, la pasarela avisa a /pago/confirmacion.
 */
class ControladorPagos
{
    public function iniciar(): void
    {
        $cuotas = Cuota::pendientesPorIds(Sesion::idUsuario(), (array) ($_POST['cuotas'] ?? []));
        if (!$cuotas) {
            mensaje('error', 'Las cuotas seleccionadas ya no están pendientes.');
            redirigir('/mis-cuotas');
        }

        $transaccion = Transaccion::crear(Sesion::idUsuario(), $cuotas, configuracion('pagos.pasarela'));
        try {
            $inicio = Pasarelas::actual()->iniciar($transaccion, Sesion::usuario());
        } catch (Throwable $error) {
            error_log((string) $error);
            mensaje('error', 'No pudimos conectar con el sistema de pago. Intente más tarde.');
            redirigir('/mis-cuotas');
        }

        Transaccion::guardarCodigo((int) $transaccion['id'], $inicio['codigo']);
        redirigir($inicio['url'], true);
    }

    /** Aviso servidor a servidor desde la pasarela (Flow envía "token"). */
    public function confirmacion(): void
    {
        $codigoPasarela = (string) ($_POST['token'] ?? ''); // Flow envía el campo con el nombre "token"
        try {
            Transaccion::sincronizar($codigoPasarela);
            http_response_code(200);
            echo 'OK';
        } catch (Throwable $error) {
            error_log('Confirmación de pago: ' . $error);
            http_response_code(500);
        }
    }

    /** El socio vuelve desde la pasarela. */
    public function retorno(): void
    {
        $codigoPasarela = (string) ($_POST['token'] ?? $_GET['token'] ?? '');
        $transaccion = Transaccion::sincronizar($codigoPasarela);
        if (!$transaccion) {
            mensaje('error', 'No encontramos el pago. Si se realizó un cobro, contacte a la directiva.');
            redirigir('/mis-cuotas');
        }
        // Redirección GET: así el navegador vuelve a enviar la cookie de sesión.
        redirigir('/pago/resultado/' . $transaccion['id']);
    }

    public function resultado(int $id): void
    {
        $transaccion = Transaccion::buscar($id);
        if (!$transaccion || (int) $transaccion['socio_id'] !== Sesion::idUsuario()) {
            redirigir('/mis-cuotas');
        }

        if ($transaccion['estado'] === 'aprobada' && $transaccion['pago_id']) {
            mensaje('exito', '¡Pago realizado con éxito! Le enviamos el comprobante a su correo.');
            redirigir('/comprobante/' . $transaccion['pago_id']);
        }

        Vista::mostrar('socio/pago_resultado', ['titulo' => 'Resultado del pago', 'transaccion' => $transaccion]);
    }

    /* ---------- Solo para la pasarela simulada (pruebas) ---------- */

    public function simulado(): void
    {
        $transaccion = Transaccion::porCodigo((string) ($_GET['codigo'] ?? ''));
        if (configuracion('pagos.pasarela') !== 'simulada' || !$transaccion || (int) $transaccion['socio_id'] !== Sesion::idUsuario()) {
            redirigir('/mis-cuotas');
        }
        Vista::mostrar('socio/pago_simulado', ['titulo' => 'Pasarela de prueba', 'transaccion' => $transaccion]);
    }

    public function simuladoResponder(): void
    {
        $codigoPasarela = (string) ($_POST['codigo'] ?? '');
        $transaccion = Transaccion::porCodigo($codigoPasarela);
        if (configuracion('pagos.pasarela') !== 'simulada' || !$transaccion || (int) $transaccion['socio_id'] !== Sesion::idUsuario()) {
            redirigir('/mis-cuotas');
        }
        $_SESSION['_pago_simulado'][$codigoPasarela] = ($_POST['decision'] ?? '') === 'aprobar' ? 'aprobada' : 'rechazada';
        redirigir('/pago/retorno?token=' . urlencode($codigoPasarela));
    }
}
