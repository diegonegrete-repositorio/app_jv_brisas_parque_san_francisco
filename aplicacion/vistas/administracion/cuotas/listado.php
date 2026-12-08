<?php
$filtros = http_build_query(array_filter(['estado' => $estado, 'periodo' => $periodo, 'buscar' => $buscar]));
$pagadas = $estado === 'pagada';
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="mb-0 me-auto"><i class="bi bi-cash-coin"></i> Cuotas</h1>
    <a href="<?= direccion('/administracion/pagos') ?>" class="btn btn-primary"><i class="bi bi-journal-check"></i> Registro de pagos</a>
    <button class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#generar"><i class="bi bi-calendar-plus"></i> Generar cuotas del mes</button>
</div>

<div class="collapse mb-4" id="generar">
    <form method="post" action="<?= direccion('/administracion/cuotas/generar') ?>" class="tarjeta row g-3 align-items-end">
        <?= campo_seguridad() ?>
        <div class="col-md-4">
            <label for="g-periodo" class="form-label">Mes</label>
            <input type="month" class="form-control" id="g-periodo" name="periodo" value="<?= date('Y-m') ?>" required>
        </div>
        <div class="col-md-4">
            <label for="g-monto" class="form-label">Monto por socio</label>
            <input type="number" class="form-control" id="g-monto" name="monto" min="1" value="<?= (int) configuracion('cuotas.monto_mensual') ?>" required>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100">Generar para todos los socios</button>
        </div>
        <p class="form-text mb-0">Crea la cuota del mes a cada socio activo. Si un socio ya la tiene, no se duplica.</p>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="cifra"><div class="etiqueta">Pagado <?= $periodo ? escapar(periodo_texto($periodo)) : '(todos los meses)' ?></div>
            <div class="valor"><?= pesos($resumen['monto_pagado'] ?? 0) ?></div><small><?= (int) ($resumen['cantidad_pagadas'] ?? 0) ?> cuotas</small></div>
    </div>
    <div class="col-md-6">
        <div class="cifra alerta"><div class="etiqueta">Pendiente <?= $periodo ? escapar(periodo_texto($periodo)) : '(todos los meses)' ?></div>
            <div class="valor"><?= pesos($resumen['monto_pendiente'] ?? 0) ?></div><small><?= (int) ($resumen['cantidad_pendientes'] ?? 0) ?> cuotas</small></div>
    </div>
</div>

<ul class="nav nav-pills grandes mb-3">
    <li class="nav-item"><a class="nav-link <?= !$pagadas ? 'active' : '' ?>" href="<?= direccion('/administracion/cuotas?' . http_build_query(array_filter(['periodo' => $periodo, 'buscar' => $buscar]))) ?>">Pendientes</a></li>
    <li class="nav-item"><a class="nav-link <?= $pagadas ? 'active' : '' ?>" href="<?= direccion('/administracion/cuotas?' . http_build_query(array_filter(['estado' => 'pagada', 'periodo' => $periodo, 'buscar' => $buscar]))) ?>">Pagadas</a></li>
</ul>

<form method="get" action="<?= direccion('/administracion/cuotas') ?>" class="tarjeta mb-3 row g-2 align-items-end">
    <input type="hidden" name="estado" value="<?= escapar($estado) ?>">
    <div class="col-md-4">
        <label for="periodo" class="form-label">Mes</label>
        <select class="form-select" id="periodo" name="periodo">
            <option value="">Todos los meses</option>
            <?php foreach ($periodos as $periodoDisponible): ?>
                <option value="<?= escapar($periodoDisponible) ?>" <?= $periodoDisponible === $periodo ? 'selected' : '' ?>><?= escapar(periodo_texto($periodoDisponible)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-5">
        <label for="buscar" class="form-label">Socio</label>
        <input type="search" class="form-control" id="buscar" name="buscar" value="<?= escapar($buscar) ?>" placeholder="Nombre o RUT">
    </div>
    <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrar</button></div>
</form>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= direccion('/administracion/cuotas/exportar?' . $filtros) ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Exportar a Excel</a>
    <form method="post" action="<?= direccion('/administracion/cuotas/enviar-resumen') ?>">
        <?= campo_seguridad() ?>
        <input type="hidden" name="periodo" value="<?= escapar($periodo) ?>">
        <button class="btn btn-outline-primary"><i class="bi bi-envelope"></i> Enviar resumen a la directiva</button>
    </form>
    <form method="post" action="<?= direccion('/administracion/cuotas/enviar-recordatorios') ?>"
          data-confirmar="¿Enviar un correo de recordatorio a todos los socios con cuotas vencidas?">
        <?= campo_seguridad() ?>
        <button class="btn btn-outline-primary"><i class="bi bi-bell"></i> Recordar deuda a los socios</button>
    </form>
</div>

<div class="tarjeta p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
            <tr>
                <th>Mes</th><th>Socio</th><th>RUT</th><th>Monto</th>
                <?php if ($pagadas): ?><th>Pagada el</th><th>Comprobante</th><?php else: ?><th>Vence</th><th class="text-end">Acción</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cuotas as $cuota): ?>
                <tr>
                    <td class="text-nowrap"><?= escapar(periodo_texto($cuota['periodo'])) ?></td>
                    <td><?= escapar($cuota['nombre']) ?></td>
                    <td class="text-nowrap"><?= escapar(rut_formato($cuota['rut'])) ?></td>
                    <td><?= pesos($cuota['monto']) ?></td>
                    <?php if ($pagadas): ?>
                        <td class="text-nowrap"><?= fecha($cuota['pagada_en'], true) ?></td>
                        <td><a href="<?= direccion('/comprobante/' . $cuota['pago_id']) ?>"><?= escapar($cuota['comprobante']) ?></a>
                            <small class="text-body-secondary"><?= escapar(Pago::textoMedio($cuota['metodo'])) ?></small></td>
                    <?php else: ?>
                        <td class="text-nowrap"><span class="etiqueta-estado <?= $cuota['vencimiento'] < date('Y-m-d') ? 'vencida' : 'por-vencer' ?>"><?= fecha($cuota['vencimiento']) ?></span></td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <form method="post" action="<?= direccion('/administracion/cuotas/' . $cuota['id'] . '/pago-presencial') ?>"
                                      data-confirmar="¿Registrar pago en efectivo de <?= escapar($cuota['nombre']) ?> por <?= pesos($cuota['monto']) ?>?">
                                    <?= campo_seguridad() ?>
                                    <button class="btn btn-sm btn-outline-success text-nowrap"><i class="bi bi-cash"></i> Pagó en efectivo</button>
                                </form>
                                <form method="post" action="<?= direccion('/administracion/cuotas/' . $cuota['id'] . '/eliminar') ?>"
                                      data-confirmar="¿Eliminar la cuota de <?= escapar(periodo_texto($cuota['periodo'])) ?> de <?= escapar($cuota['nombre']) ?>? Úselo solo si el socio está exento o la cuota se creó por error.">
                                    <?= campo_seguridad() ?>
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar cuota"><i class="bi bi-trash"></i><span class="visually-hidden">Eliminar cuota</span></button>
                                </form>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$cuotas): ?><tr><td colspan="6" class="text-center py-4">No hay cuotas con estos filtros.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
