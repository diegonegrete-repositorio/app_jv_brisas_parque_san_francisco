<?php
/**
 * Página principal "/".
 * - Sin sesión: formulario de ingreso.
 * - Socio: su panel (cuotas pendientes y últimas noticias).
 * - Administrador: panel de la directiva con resumen.
 */
class ControladorInicio
{
    public function mostrar(): void
    {
        if (!Sesion::estaConectado()) {
            Vista::mostrar('acceso/ingresar', ['titulo' => 'Ingresar']);
            return;
        }

        if (Sesion::esAdministrador()) {
            $periodo = date('Y-m');
            Vista::mostrar('administracion/panel', [
                'titulo'          => 'Panel de la directiva',
                'totalSocios'     => Socio::contarActivos(),
                'resumenMes'      => Cuota::resumen($periodo),
                'resumenTotal'    => Cuota::resumen(),
                'periodo'         => $periodo,
                'noticias'        => Noticia::listar(3),
            ]);
            return;
        }

        $pendientes = Cuota::delSocio(Sesion::idUsuario(), 'pendiente');
        Vista::mostrar('socio/panel', [
            'titulo'      => 'Inicio',
            'pendientes'  => $pendientes,
            'deuda'       => array_sum(array_column($pendientes, 'monto')),
            'noticias'    => Noticia::listar(3),
        ]);
    }
}
