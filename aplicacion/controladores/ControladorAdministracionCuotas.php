<?php
/**
 * Administración de cuotas:
 *  - Ver detalle de cuotas pagadas y pendientes
 *  - Exportar a Excel
 *  - Generar las cuotas de un mes
 *  - Registrar pagos presenciales (efectivo)
 *  - Eliminar una cuota pendiente (socio exento o cuota creada por error)
 *  - Enviar el resumen por correo a la directiva
 *  - Enviar un recordatorio de deuda a los socios atrasados
 */
class ControladorAdministracionCuotas
{
    public function mostrar(): void
    {
        [$estado, $periodo, $buscar] = $this->filtros();

        Vista::mostrar('administracion/cuotas/listado', [
            'titulo'    => 'Cuotas',
            'estado'    => $estado,
            'periodo'   => $periodo,
            'buscar'    => $buscar,
            'cuotas'    => Cuota::detalle($estado, $periodo, $buscar),
            'periodos'  => Cuota::periodos(),
            'resumen'   => Cuota::resumen($periodo ?: null),
        ]);
    }

    /**
     * Exporta a un archivo CSV que Excel abre directamente
     * (separado por ";" y con tildes correctas).
     */
    public function exportar(): void
    {
        [$estado, $periodo, $buscar] = $this->filtros();
        $cuotas = Cuota::detalle($estado, $periodo, $buscar);

        $nombre = sprintf('cuotas_%s_%s.csv', $estado === 'pagada' ? 'pagadas' : 'pendientes', $periodo ?: 'todas');
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nombre . '"');

        $salida = fopen('php://output', 'w');
        fwrite($salida, "\xEF\xBB\xBF"); // BOM: para que Excel muestre bien las tildes
        fputcsv($salida, ['Período', 'RUT', 'Nombre', 'Correo', 'Teléfono', 'Monto', 'Vencimiento', 'Estado', 'Fecha de pago', 'Comprobante', 'Medio de pago'], ';');
        foreach ($cuotas as $cuota) {
            fputcsv($salida, [
                periodo_texto($cuota['periodo']),
                rut_formato($cuota['rut']),
                $cuota['nombre'],
                $cuota['correo'],
                $cuota['telefono'],
                $cuota['monto'],
                fecha($cuota['vencimiento']),
                ucfirst($cuota['estado']),
                fecha($cuota['pagada_en'], true),
                $cuota['comprobante'],
                Pago::textoMedio($cuota['metodo']),
            ], ';');
        }
        fclose($salida);
    }

    public function generar(): void
    {
        $periodo = $_POST['periodo'] ?? '';
        $monto   = (int) ($_POST['monto'] ?? 0);

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periodo) || $monto <= 0) {
            mensaje('error', 'Indique un mes y un monto válidos.');
            redirigir('/administracion/cuotas');
        }

        $creadas = Cuota::generarPeriodo($periodo, $monto, (int) configuracion('cuotas.dia_vencimiento'));
        mensaje('exito', "Se generaron $creadas cuotas para " . periodo_texto($periodo) . '. (Los socios que ya la tenían no se duplican).');
        redirigir('/administracion/cuotas?periodo=' . $periodo);
    }

    /** Para vecinos que pagan en efectivo en la sede. */
    public function pagoPresencial(int $id): void
    {
        $cuota = Cuota::buscar($id);
        if (!$cuota || $cuota['estado'] !== 'pendiente') {
            mensaje('error', 'La cuota no existe o ya estaba pagada.');
            redirigir('/administracion/cuotas');
        }

        $pagoId = Cuota::registrarPago((int) $cuota['socio_id'], [$cuota], 'efectivo', null, Sesion::idUsuario());
        ControladorCuotas::enviarComprobante($pagoId);
        mensaje('exito', 'Pago en efectivo registrado. Comprobante ' . sprintf('JV-%06d', $pagoId) . '.');
        redirigir($_SERVER['HTTP_REFERER'] ?? direccion('/administracion/cuotas'), true);
    }

    /** Sistema: despliega y envía el detalle de cuotas al correo de la directiva. */
    public function enviarResumen(): void
    {
        $periodo = $_POST['periodo'] ?? '';
        $periodo = preg_match('/^\d{4}-\d{2}$/', $periodo) ? $periodo : '';

        Correo::enviar(configuracion('correo.directiva'), 'Resumen de cuotas ' . ($periodo ? periodo_texto($periodo) : '(todos los meses)'), 'resumen_cuotas', [
            'periodo'    => $periodo,
            'resumen'    => Cuota::resumen($periodo ?: null),
            'pendientes' => Cuota::detalle('pendiente', $periodo),
            'pagadas'    => Cuota::detalle('pagada', $periodo),
        ]);

        mensaje('exito', 'El resumen de cuotas fue enviado a ' . configuracion('correo.directiva') . '.');
        redirigir('/administracion/cuotas' . ($periodo ? "?periodo=$periodo" : ''));
    }

    /** Elimina una cuota pendiente. Las pagadas no se pueden eliminar (primero se anula el pago). */
    public function eliminar(int $id): void
    {
        $cuota = Cuota::buscar($id);
        if (!$cuota || !Cuota::eliminarPendiente($id)) {
            mensaje('error', 'Solo se pueden eliminar cuotas pendientes. Si la cuota está pagada, primero anule el pago.');
        } else {
            mensaje('exito', 'Se eliminó la cuota de ' . periodo_texto($cuota['periodo']) . '.');
        }
        redirigir($_SERVER['HTTP_REFERER'] ?? direccion('/administracion/cuotas'), true);
    }

    /**
     * Sistema: envía un correo amable a cada socio que tiene cuotas vencidas,
     * con el detalle de lo que debe y el enlace para pagar en línea.
     */
    public function enviarRecordatorios(): void
    {
        $enviados  = 0;
        $sinCorreo = 0;
        foreach (Cuota::sociosConDeuda() as $socio) {
            if (!$socio['correo']) {
                $sinCorreo++;
                continue;
            }
            Correo::enviar($socio['correo'], 'Recordatorio de cuotas pendientes', 'recordatorio_deuda', ['socio' => $socio]);
            $enviados++;
        }

        if ($enviados === 0 && $sinCorreo === 0) {
            mensaje('exito', '¡Buenas noticias! No hay socios con cuotas vencidas.');
        } else {
            $texto = "Se envió el recordatorio a $enviados socio(s) con cuotas vencidas.";
            if ($sinCorreo > 0) {
                $texto .= " Hay $sinCorreo socio(s) con deuda que no tienen correo: puede verlos en la lista de pendientes y avisarles por teléfono.";
            }
            mensaje('exito', $texto);
        }
        redirigir('/administracion/cuotas');
    }

    private function filtros(): array
    {
        $estado  = ($_GET['estado'] ?? '') === 'pagada' ? 'pagada' : 'pendiente';
        $periodo = preg_match('/^\d{4}-\d{2}$/', $_GET['periodo'] ?? '') ? $_GET['periodo'] : '';
        $buscar  = trim($_GET['buscar'] ?? '');
        return [$estado, $periodo, $buscar];
    }
}
