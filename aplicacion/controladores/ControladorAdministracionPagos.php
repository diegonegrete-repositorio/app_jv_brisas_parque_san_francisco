<?php
/**
 * Administración de pagos:
 *  - Registro de todos los pagos, con filtros por fecha, medio de pago y estado
 *  - Exportar el registro a Excel
 *  - Registrar un pago presencial de una o varias cuotas (efectivo o transferencia)
 *  - Anular un pago registrado por error
 */
class ControladorAdministracionPagos
{
    /** Medios que la directiva puede registrar a mano (el pago en línea lo registra la pasarela). */
    private const MEDIOS_PRESENCIALES = ['efectivo', 'transferencia'];

    public function mostrar(): void
    {
        $filtros = $this->filtros();

        Vista::mostrar('administracion/pagos/listado', [
            'titulo'   => 'Registro de pagos',
            'filtros'  => $filtros,
            'pagos'    => Pago::listar($filtros),
            'totales'  => Pago::totales($filtros),
        ]);
    }

    /** Exporta el registro de pagos (con los mismos filtros de la pantalla) a Excel. */
    public function exportar(): void
    {
        $filtros = $this->filtros();
        $pagos   = Pago::listar($filtros);

        $nombre = sprintf('pagos_%s_al_%s.csv', $filtros['desde'] ?: 'inicio', $filtros['hasta'] ?: date('Y-m-d'));
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nombre . '"');

        $salida = fopen('php://output', 'w');
        fwrite($salida, "\xEF\xBB\xBF"); // BOM: para que Excel muestre bien las tildes
        fputcsv($salida, ['Comprobante', 'Fecha', 'RUT', 'Nombre', 'Medio de pago', 'Monto', 'Cuotas', 'Referencia', 'Registrado por', 'Estado', 'Motivo de anulación'], ';');
        foreach ($pagos as $pago) {
            fputcsv($salida, [
                $pago['codigo'],
                fecha($pago['creado_en'], true),
                rut_formato($pago['rut']),
                $pago['nombre'],
                Pago::textoMedio($pago['metodo']),
                $pago['monto_total'],
                $pago['estado'] === 'anulado' ? count(json_decode((string) $pago['cuotas_anuladas'], true) ?: []) : $pago['cantidad_cuotas'],
                $pago['referencia'],
                $pago['registrado_por_nombre'] ?? ($pago['metodo'] === 'en_linea' ? 'Pago en línea' : ''),
                ucfirst($pago['estado']),
                $pago['motivo_anulacion'],
            ], ';');
        }
        fclose($salida);
    }

    /**
     * Registra en la ficha del socio un pago presencial de una o varias cuotas.
     * Envía el comprobante por correo y muestra el comprobante para imprimir.
     */
    public function registrar(int $id): void
    {
        $socio = Socio::buscar($id);
        if (!$socio) {
            mensaje('error', 'No encontramos ese socio.');
            redirigir('/administracion/socios');
        }
        $volver = '/administracion/socios/' . $id;

        $cuotas     = Cuota::pendientesPorIds($id, (array) ($_POST['cuotas'] ?? []));
        $metodo     = $_POST['metodo'] ?? '';
        $referencia = trim($_POST['referencia'] ?? '');

        if (!$cuotas) {
            mensaje('error', 'Marque al menos una cuota para registrar el pago.');
            redirigir($volver);
        }
        if (!in_array($metodo, self::MEDIOS_PRESENCIALES, true)) {
            mensaje('error', 'Elija si pagó en efectivo o por transferencia.');
            redirigir($volver);
        }
        if (mb_strlen($referencia) > 100) {
            mensaje('error', 'La referencia puede tener como máximo 100 letras.');
            redirigir($volver);
        }

        $pagoId = Cuota::registrarPago($id, $cuotas, $metodo, $referencia ?: null, Sesion::idUsuario());
        ControladorCuotas::enviarComprobante($pagoId);

        $aviso = $socio['correo'] ? ' Se envió el comprobante a ' . $socio['correo'] . '.' : ' El socio no tiene correo: puede imprimirle este comprobante.';
        mensaje('exito', sprintf('Pago registrado: %d cuota(s) por %s.', count($cuotas), pesos(array_sum(array_column($cuotas, 'monto')))) . $aviso);
        redirigir('/comprobante/' . $pagoId);
    }

    /**
     * Anula un pago registrado por error. Las cuotas vuelven a quedar pendientes
     * y el pago queda en el historial marcado como ANULADO, con su motivo.
     */
    public function anular(int $id): void
    {
        $pago   = Cuota::pago($id);
        $motivo = trim($_POST['motivo'] ?? '');

        if (!$pago) {
            mensaje('error', 'No encontramos ese pago.');
            redirigir('/administracion/pagos');
        }
        if ($motivo === '' || mb_strlen($motivo) > 255) {
            mensaje('error', 'Escriba el motivo de la anulación (máximo 255 letras).');
            redirigir('/comprobante/' . $id);
        }

        if (!Pago::anular($id, Sesion::idUsuario(), $motivo)) {
            mensaje('error', 'Este pago ya estaba anulado.');
            redirigir('/comprobante/' . $id);
        }

        $texto = 'El pago ' . $pago['codigo'] . ' fue anulado y sus cuotas volvieron a quedar pendientes.';
        if ($pago['metodo'] === 'en_linea') {
            $texto .= ' Recuerde: si corresponde devolver el dinero, eso se hace en el sitio de la pasarela de pago, no en esta app.';
        }
        mensaje('exito', $texto);
        redirigir('/comprobante/' . $id);
    }

    /** Lee y valida los filtros de la dirección (?desde=...&hasta=...). */
    private function filtros(): array
    {
        $fechaValida = fn(string $fecha) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) ? $fecha : '';

        $medio  = $_GET['medio'] ?? '';
        $estado = $_GET['estado'] ?? '';
        return [
            'desde'  => $fechaValida($_GET['desde'] ?? ''),
            'hasta'  => $fechaValida($_GET['hasta'] ?? ''),
            'medio'  => array_key_exists($medio, Pago::MEDIOS) ? $medio : '',
            'estado' => in_array($estado, ['vigente', 'anulado'], true) ? $estado : '',
            'buscar' => trim($_GET['buscar'] ?? ''),
        ];
    }
}
