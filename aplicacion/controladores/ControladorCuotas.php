<?php
/**
 * Cuotas del socio: consultar pendientes/pagadas, pagar y ver comprobante.
 */
class ControladorCuotas
{
    public function mostrar(): void
    {
        $pendientes = Cuota::delSocio(Sesion::idUsuario(), 'pendiente');
        Vista::mostrar('socio/cuotas', [
            'titulo'     => 'Mis cuotas',
            'pendientes' => $pendientes,
            'pagadas'    => Cuota::delSocio(Sesion::idUsuario(), 'pagada'),
            'deuda'      => array_sum(array_column($pendientes, 'monto')),
            'pestana'    => ($_GET['ver'] ?? '') === 'pagadas' ? 'pagadas' : 'pendientes',
        ]);
    }

    /** Paso 1: el socio elige cuotas y ve el resumen antes de pagar. */
    public function confirmarPago(): void
    {
        $cuotas = Cuota::pendientesPorIds(Sesion::idUsuario(), (array) ($_POST['cuotas'] ?? []));
        if (!$cuotas) {
            mensaje('aviso', 'Marque al menos una cuota para pagar.');
            redirigir('/mis-cuotas');
        }

        Vista::mostrar('socio/confirmar_pago', [
            'titulo' => 'Confirmar pago',
            'cuotas' => $cuotas,
            'total'  => array_sum(array_column($cuotas, 'monto')),
        ]);
    }

    public function comprobante(int $id): void
    {
        $pago = Cuota::pago($id);
        if (!$pago || ((int) $pago['socio_id'] !== Sesion::idUsuario() && !Sesion::esAdministrador())) {
            http_response_code(404);
            Vista::mostrar('errores/404', ['titulo' => 'Comprobante no encontrado']);
            return;
        }

        Vista::mostrar('socio/comprobante', [
            'titulo' => 'Comprobante ' . $pago['codigo'],
            'pago'   => $pago,
            'cuotas' => Pago::cuotasDelComprobante($pago),
        ]);
    }

    /** Sistema: envía el comprobante del pago al correo del socio. */
    public static function enviarComprobante(int $pagoId): void
    {
        $pago = Cuota::pago($pagoId);
        if ($pago && $pago['correo']) {
            Correo::enviar($pago['correo'], 'Comprobante de pago ' . $pago['codigo'], 'comprobante', [
                'pago'   => $pago,
                'cuotas' => Cuota::cuotasDelPago($pagoId),
            ]);
        }
    }
}
