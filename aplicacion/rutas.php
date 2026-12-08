<?php
/**
 * MAPA DE DIRECCIONES DE LA APP
 * ------------------------------------------------------------------
 * Formato:  $enrutador->mostrar('/direccion', [Controlador::class, 'funcion'], 'acceso');
 * La página principal "/" muestra el inicio de sesión o, si ya
 * ingresó, el panel del socio o del administrador.
 */

/** @var Enrutador $enrutador */

// --- Inicio y sesión (Socio y Administrador) ---
$enrutador->mostrar('/',                   [ControladorInicio::class, 'mostrar']);
$enrutador->recibir('/ingresar',          [ControladorAcceso::class, 'ingresar'], 'invitado');
$enrutador->recibir('/salir',             [ControladorAcceso::class, 'salir'], 'socio');
$enrutador->mostrar('/recuperar-clave',    [ControladorAcceso::class, 'formularioRecuperar'], 'invitado');
$enrutador->recibir('/recuperar-clave',   [ControladorAcceso::class, 'enviarRecuperacion'], 'invitado');
$enrutador->mostrar('/nueva-clave',        [ControladorAcceso::class, 'formularioNuevaClave'], 'invitado');
$enrutador->recibir('/nueva-clave',       [ControladorAcceso::class, 'guardarNuevaClave'], 'invitado');

// --- Mi cuenta (actualizar correo y clave) ---
$enrutador->mostrar('/mi-cuenta',          [ControladorCuenta::class, 'mostrar'], 'socio');
$enrutador->recibir('/mi-cuenta/correo',  [ControladorCuenta::class, 'actualizarCorreo'], 'socio');
$enrutador->recibir('/mi-cuenta/clave',   [ControladorCuenta::class, 'actualizarClave'], 'socio');

// --- Noticias públicas y reacciones ---
$enrutador->mostrar('/noticias',                     [ControladorNoticias::class, 'mostrar'], 'socio');
$enrutador->mostrar('/noticias/{id}',                [ControladorNoticias::class, 'ver'], 'socio');
$enrutador->recibir('/noticias/{id}/reaccionar',    [ControladorNoticias::class, 'reaccionar'], 'socio');

// --- Cuotas del socio ---
$enrutador->mostrar('/mis-cuotas',                   [ControladorCuotas::class, 'mostrar'], 'socio');
$enrutador->recibir('/mis-cuotas/pagar',            [ControladorCuotas::class, 'confirmarPago'], 'socio');
$enrutador->mostrar('/comprobante/{id}',             [ControladorCuotas::class, 'comprobante'], 'socio');

// --- Pago en línea (pasarela) ---
$enrutador->recibir('/pago/iniciar',                [ControladorPagos::class, 'iniciar'], 'socio');
$enrutador->mostrar('/pago/simulado',                [ControladorPagos::class, 'simulado'], 'socio');
$enrutador->recibir('/pago/simulado',               [ControladorPagos::class, 'simuladoResponder'], 'socio');
$enrutador->recibir('/pago/confirmacion',           [ControladorPagos::class, 'confirmacion'], 'externo');
$enrutador->mostrarYRecibir('/pago/retorno',          [ControladorPagos::class, 'retorno'], 'externo');
$enrutador->mostrar('/pago/resultado/{id}',          [ControladorPagos::class, 'resultado'], 'socio');

// --- Administración: socios ---
$enrutador->mostrar('/administracion/socios',                 [ControladorAdministracionSocios::class, 'mostrar'], 'administrador');
$enrutador->mostrar('/administracion/socios/nuevo',           [ControladorAdministracionSocios::class, 'nuevo'], 'administrador');
$enrutador->recibir('/administracion/socios/nuevo',          [ControladorAdministracionSocios::class, 'guardar'], 'administrador');
$enrutador->mostrar('/administracion/socios/eliminados',      [ControladorAdministracionSocios::class, 'eliminados'], 'administrador');
$enrutador->mostrar('/administracion/socios/exportar',        [ControladorAdministracionSocios::class, 'exportar'], 'administrador');
$enrutador->mostrar('/administracion/socios/{id}',            [ControladorAdministracionSocios::class, 'ver'], 'administrador');
$enrutador->mostrar('/administracion/socios/{id}/editar',     [ControladorAdministracionSocios::class, 'editar'], 'administrador');
$enrutador->recibir('/administracion/socios/{id}/editar',     [ControladorAdministracionSocios::class, 'actualizar'], 'administrador');
$enrutador->recibir('/administracion/socios/{id}/eliminar',  [ControladorAdministracionSocios::class, 'eliminar'], 'administrador');
$enrutador->recibir('/administracion/socios/{id}/reactivar', [ControladorAdministracionSocios::class, 'reactivar'], 'administrador');
$enrutador->recibir('/administracion/socios/{id}/clave-temporal', [ControladorAdministracionSocios::class, 'claveTemporal'], 'administrador');
$enrutador->mostrar('/administracion/socios/importar',        [ControladorAdministracionSocios::class, 'formularioImportar'], 'administrador');
$enrutador->recibir('/administracion/socios/importar',       [ControladorAdministracionSocios::class, 'importar'], 'administrador');
$enrutador->mostrar('/administracion/socios/plantilla',       [ControladorAdministracionSocios::class, 'plantilla'], 'administrador');
$enrutador->recibir('/administracion/socios/{id}/registrar-pago', [ControladorAdministracionPagos::class, 'registrar'], 'administrador');

// --- Administración: noticias ---
$enrutador->mostrar('/administracion/noticias',               [ControladorAdministracionNoticias::class, 'mostrar'], 'administrador');
$enrutador->mostrar('/administracion/noticias/nueva',         [ControladorAdministracionNoticias::class, 'nueva'], 'administrador');
$enrutador->recibir('/administracion/noticias/nueva',        [ControladorAdministracionNoticias::class, 'guardar'], 'administrador');
$enrutador->mostrar('/administracion/noticias/{id}/editar',  [ControladorAdministracionNoticias::class, 'editar'], 'administrador');
$enrutador->recibir('/administracion/noticias/{id}/editar',  [ControladorAdministracionNoticias::class, 'actualizar'], 'administrador');
$enrutador->recibir('/administracion/noticias/{id}/fijar',   [ControladorAdministracionNoticias::class, 'fijar'], 'administrador');
$enrutador->recibir('/administracion/noticias/{id}/eliminar',[ControladorAdministracionNoticias::class, 'eliminar'], 'administrador');

// --- Administración: cuotas ---
$enrutador->mostrar('/administracion/cuotas',                 [ControladorAdministracionCuotas::class, 'mostrar'], 'administrador');
$enrutador->mostrar('/administracion/cuotas/exportar',        [ControladorAdministracionCuotas::class, 'exportar'], 'administrador');
$enrutador->recibir('/administracion/cuotas/generar',        [ControladorAdministracionCuotas::class, 'generar'], 'administrador');
$enrutador->recibir('/administracion/cuotas/enviar-resumen', [ControladorAdministracionCuotas::class, 'enviarResumen'], 'administrador');
$enrutador->recibir('/administracion/cuotas/{id}/pago-presencial', [ControladorAdministracionCuotas::class, 'pagoPresencial'], 'administrador');
$enrutador->recibir('/administracion/cuotas/enviar-recordatorios', [ControladorAdministracionCuotas::class, 'enviarRecordatorios'], 'administrador');
$enrutador->recibir('/administracion/cuotas/{id}/eliminar',  [ControladorAdministracionCuotas::class, 'eliminar'], 'administrador');

// --- Administración: registro de pagos ---
$enrutador->mostrar('/administracion/pagos',                  [ControladorAdministracionPagos::class, 'mostrar'], 'administrador');
$enrutador->mostrar('/administracion/pagos/exportar',         [ControladorAdministracionPagos::class, 'exportar'], 'administrador');
$enrutador->recibir('/administracion/pagos/{id}/anular',     [ControladorAdministracionPagos::class, 'anular'], 'administrador');
