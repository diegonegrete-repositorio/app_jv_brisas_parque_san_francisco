<?php
/**
 * Registro de pagos: todos los pagos recibidos, con filtros y exportación a Excel.
 * Recibe $filtros, $pagos y $totales.
 */
$consulta = http_build_query(array_filter($filtros));
?>
<a href="<?= direccion('/administracion/cuotas') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a cuotas</a>

<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="mb-0 me-auto"><i class="bi bi-journal-check"></i> Registro de pagos</h1>
    <a href="<?= direccion('/administracion/pagos/exportar?' . $consulta) ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Exportar a Excel</a>
</div>

<!-- Totales de los pagos vigentes con los filtros elegidos -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="cifra"><div class="etiqueta">Total recibido</div>
            <div class="valor"><?= pesos($totales['monto']) ?></div><small><?= $totales['cantidad'] ?> pago(s)</small></div>
    </div>
    <?php foreach (Pago::MEDIOS as $medio => $texto): ?>
        <div class="col-md-6 col-lg-3">
            <div class="cifra"><div class="etiqueta"><?= escapar($texto) ?></div>
                <div class="valor"><?= pesos($totales['por_medio'][$medio]['monto']) ?></div><small><?= $totales['por_medio'][$medio]['cantidad'] ?> pago(s)</small></div>
        </div>
    <?php endforeach; ?>
</div>

<form method="get" action="<?= direccion('/administracion/pagos') ?>" class="tarjeta mb-3 row g-2 align-items-end">
    <div class="col-sm-6 col-lg-2">
        <label for="desde" class="form-label">Desde</label>
        <input type="date" class="form-control" id="desde" name="desde" value="<?= escapar($filtros['desde']) ?>">
    </div>
    <div class="col-sm-6 col-lg-2">
        <label for="hasta" class="form-label">Hasta</label>
        <input type="date" class="form-control" id="hasta" name="hasta" value="<?= escapar($filtros['hasta']) ?>">
    </div>
    <div class="col-sm-6 col-lg-2">
        <label for="medio" class="form-label">Medio de pago</label>
        <select class="form-select" id="medio" name="medio">
            <option value="">Todos</option>
            <?php foreach (Pago::MEDIOS as $medio => $texto): ?>
                <option value="<?= $medio ?>" <?= $filtros['medio'] === $medio ? 'selected' : '' ?>><?= escapar($texto) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-sm-6 col-lg-2">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado">
            <option value="">Todos</option>
            <option value="vigente" <?= $filtros['estado'] === 'vigente' ? 'selected' : '' ?>>Vigentes</option>
            <option value="anulado" <?= $filtros['estado'] === 'anulado' ? 'selected' : '' ?>>Anulados</option>
        </select>
    </div>
    <div class="col-sm-8 col-lg-2">
        <label for="buscar" class="form-label">Socio o comprobante</label>
        <input type="search" class="form-control" id="buscar" name="buscar" value="<?= escapar($filtros['buscar']) ?>" placeholder="Nombre, RUT o JV-…">
    </div>
    <div class="col-sm-4 col-lg-2 d-flex gap-2">
        <button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Filtrar</button>
        <?php if ($consulta): ?>
            <a href="<?= direccion('/administracion/pagos') ?>" class="btn btn-outline-secondary" title="Quitar filtros"><i class="bi bi-x-lg"></i><span class="visually-hidden">Quitar filtros</span></a>
        <?php endif; ?>
    </div>
</form>

<div class="tarjeta p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Comprobante</th><th>Fecha</th><th>Socio</th><th>Medio</th><th class="text-end">Monto</th><th>Estado</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pagos as $pago): $anulado = $pago['estado'] === 'anulado'; ?>
                <tr class="<?= $anulado ? 'fila-anulada' : '' ?>">
                    <td class="text-nowrap"><a href="<?= direccion('/comprobante/' . $pago['id']) ?>"><strong><?= escapar($pago['codigo']) ?></strong></a></td>
                    <td class="text-nowrap"><?= fecha($pago['creado_en'], true) ?></td>
                    <td><a href="<?= direccion('/administracion/socios/' . $pago['socio_id']) ?>" class="text-reset"><?= escapar($pago['nombre']) ?></a>
                        <small class="text-body-secondary d-block"><?= escapar(rut_formato($pago['rut'])) ?></small></td>
                    <td><?= escapar(Pago::textoMedio($pago['metodo'])) ?>
                        <?php if ($pago['referencia']): ?><small class="text-body-secondary d-block">Ref. <?= escapar($pago['referencia']) ?></small><?php endif; ?>
                        <?php if ($pago['registrado_por_nombre']): ?><small class="text-body-secondary d-block">Registró: <?= escapar($pago['registrado_por_nombre']) ?></small><?php endif; ?></td>
                    <td class="text-end text-nowrap"><strong><?= pesos($pago['monto_total']) ?></strong></td>
                    <td>
                        <?php if ($anulado): ?>
                            <span class="etiqueta-estado vencida">Anulado</span>
                            <small class="text-body-secondary d-block"><?= escapar($pago['motivo_anulacion']) ?></small>
                        <?php else: ?>
                            <span class="etiqueta-estado pagada">Vigente</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagos): ?><tr><td colspan="6" class="text-center py-4">No hay pagos con estos filtros.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<p class="form-text mt-2">Los totales de arriba solo suman los pagos vigentes. Para anular un pago, abra su comprobante.</p>
