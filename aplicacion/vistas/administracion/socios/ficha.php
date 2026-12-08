<?php
/** Ficha completa de un socio, para la directiva. */
$activo = (bool) $socio['activo'];
?>
<a href="<?= direccion($activo ? '/administracion/socios' : '/administracion/socios/eliminados') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver</a>

<section class="saludo d-flex flex-wrap align-items-center gap-3 mb-4">
    <div class="avatar" aria-hidden="true"><?= escapar(iniciales($socio['nombre'])) ?></div>
    <div class="me-auto">
        <h1 class="h2 mb-0"><?= escapar($socio['nombre']) ?></h1>
        <p class="mb-0 text-body-secondary">
            RUT <?= escapar(rut_formato($socio['rut'])) ?>
            <?php if ($socio['rol'] === 'administrador'): ?> · <span class="badge text-bg-success">Directiva</span><?php endif; ?>
            <?php if (!$activo): ?> · <span class="badge text-bg-danger">Eliminado el <?= fecha($socio['eliminado_en']) ?></span><?php endif; ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($activo): ?>
            <a href="<?= direccion('/administracion/socios/' . $socio['id'] . '/editar') ?>" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Editar datos</a>
            <form method="post" action="<?= direccion('/administracion/socios/' . $socio['id'] . '/clave-temporal') ?>"
                  data-confirmar="¿Generar una nueva clave temporal para <?= escapar($socio['nombre']) ?>?">
                <?= campo_seguridad() ?>
                <button class="btn btn-outline-primary"><i class="bi bi-key"></i> Clave temporal</button>
            </form>
        <?php else: ?>
            <form method="post" action="<?= direccion('/administracion/socios/' . $socio['id'] . '/reactivar') ?>">
                <?= campo_seguridad() ?>
                <button class="btn btn-primary"><i class="bi bi-arrow-counterclockwise"></i> Reactivar socio</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="tarjeta h-100">
            <h2 class="h4">Datos de contacto</h2>
            <dl class="row mb-0">
                <dt class="col-5">Correo</dt>
                <dd class="col-7"><?= $socio['correo'] ? escapar($socio['correo']) : '<span class="text-body-secondary">Sin correo</span>' ?></dd>
                <dt class="col-5">Teléfono</dt>
                <dd class="col-7"><?= $socio['telefono'] ? escapar($socio['telefono']) : '—' ?></dd>
                <dt class="col-5">Dirección</dt>
                <dd class="col-7"><?= $socio['direccion'] ? escapar($socio['direccion']) : '—' ?></dd>
                <dt class="col-5">Socio desde</dt>
                <dd class="col-7"><?= fecha($socio['fecha_ingreso']) ?></dd>
                <dt class="col-5">Último ingreso</dt>
                <dd class="col-7 mb-0"><?= $socio['ultimo_acceso'] ? fecha($socio['ultimo_acceso'], true) : 'Nunca ha ingresado' ?></dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="row g-3 h-100">
            <div class="col-sm-6">
                <div class="cifra <?= $deuda > 0 ? 'alerta' : '' ?>">
                    <div class="etiqueta">Deuda actual</div>
                    <div class="valor"><?= pesos($deuda) ?></div>
                    <small><?= count($pendientes) ?> cuota(s) pendiente(s)</small>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="cifra">
                    <div class="etiqueta">Total pagado</div>
                    <div class="valor"><?= pesos(array_sum(array_column($pagadas, 'monto'))) ?></div>
                    <small><?= count($pagadas) ?> cuota(s) pagada(s)</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="tarjeta h-100">
            <h2 class="h4">Cuotas pendientes</h2>
            <?php if (!$pendientes): ?>
                <p class="mb-0"><span class="etiqueta-estado pagada">Al día</span> No tiene cuotas pendientes.</p>
            <?php elseif (!$activo): ?>
                <?php foreach ($pendientes as $cuota): ?>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <strong><?= escapar(periodo_texto($cuota['periodo'])) ?></strong><span><?= pesos($cuota['monto']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Registrar un pago presencial: se marcan una o varias cuotas y se indica el medio de pago -->
                <p class="mb-2">Si el socio pagó en la sede o por transferencia, marque las cuotas y registre el pago.</p>
                <form method="post" action="<?= direccion('/administracion/socios/' . $socio['id'] . '/registrar-pago') ?>" id="form-pago"
                      data-confirmar="¿Registrar el pago de las cuotas marcadas? Se enviará el comprobante al socio.">
                    <?= campo_seguridad() ?>
                    <button type="button" class="btn btn-sm btn-outline-primary mb-2" id="marcar-todas">Desmarcar todas</button>

                    <?php foreach ($pendientes as $cuota): $vencida = $cuota['vencimiento'] < date('Y-m-d'); ?>
                        <div class="d-flex align-items-center gap-2 fila-cuota">
                            <label class="cuota-item flex-grow-1 mb-2">
                                <input class="form-check-input m-0" type="checkbox" name="cuotas[]" value="<?= (int) $cuota['id'] ?>"
                                       data-monto="<?= (int) $cuota['monto'] ?>" checked>
                                <div>
                                    <div class="periodo"><?= escapar(periodo_texto($cuota['periodo'])) ?></div>
                                    <span class="etiqueta-estado <?= $vencida ? 'vencida' : 'por-vencer' ?>"><?= $vencida ? 'Vencida el ' : 'Vence el ' ?><?= fecha($cuota['vencimiento']) ?></span>
                                </div>
                                <div class="monto"><?= pesos($cuota['monto']) ?></div>
                            </label>
                            <!-- Este botón pertenece al formulario "eliminar-cuota-N" que está más abajo -->
                            <button type="submit" form="eliminar-cuota-<?= (int) $cuota['id'] ?>" class="btn btn-outline-danger mb-2"
                                    title="Eliminar esta cuota (socio exento)"><i class="bi bi-trash"></i><span class="visually-hidden">Eliminar cuota de <?= escapar(periodo_texto($cuota['periodo'])) ?></span></button>
                        </div>
                    <?php endforeach; ?>

                    <div class="row g-2 mt-1">
                        <div class="col-sm-6">
                            <label for="metodo" class="form-label">¿Cómo pagó?</label>
                            <select class="form-select" id="metodo" name="metodo" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="referencia" class="form-label">Referencia <small class="text-body-secondary">(opcional)</small></label>
                            <input type="text" class="form-control" id="referencia" name="referencia" maxlength="100" placeholder="N° de transferencia o recibo">
                        </div>
                    </div>

                    <div class="barra-pago position-static mt-3">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <div>
                                <div class="text-body-secondary">Total recibido</div>
                                <div class="fs-3 fw-bold" id="total-pago"><?= pesos($deuda) ?></div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg ms-auto" id="boton-pagar"><i class="bi bi-cash-coin"></i> Registrar pago</button>
                        </div>
                    </div>
                </form>

                <!-- Formularios para eliminar cuotas (van fuera del formulario de pago, porque un formulario no puede ir dentro de otro) -->
                <?php foreach ($pendientes as $cuota): ?>
                    <form method="post" action="<?= direccion('/administracion/cuotas/' . $cuota['id'] . '/eliminar') ?>" id="eliminar-cuota-<?= (int) $cuota['id'] ?>"
                          data-confirmar="¿Eliminar la cuota de <?= escapar(periodo_texto($cuota['periodo'])) ?>? Úselo solo si el socio está exento o la cuota se creó por error.">
                        <?= campo_seguridad() ?>
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="tarjeta h-100">
            <h2 class="h4">Pagos realizados</h2>
            <?php if (!$pagos): ?>
                <p class="mb-0 text-body-secondary">Todavía no hay pagos registrados.</p>
            <?php endif; ?>
            <?php foreach ($pagos as $pago): ?>
                <div class="d-flex flex-wrap align-items-center gap-2 py-2 border-bottom">
                    <div class="me-auto">
                        <a href="<?= direccion('/comprobante/' . $pago['id']) ?>"><strong><?= escapar($pago['codigo']) ?></strong></a>
                        <?php if ($pago['estado'] === 'anulado'): ?><span class="etiqueta-estado vencida">Anulado</span><?php endif; ?>
                        <small class="text-body-secondary d-block"><?= fecha($pago['creado_en'], true) ?> · <?= escapar(Pago::textoMedio($pago['metodo'])) ?>
                            <?php if ($pago['estado'] !== 'anulado'): ?> · <?= (int) $pago['cantidad_cuotas'] ?> cuota(s)<?php endif; ?></small>
                    </div>
                    <strong class="<?= $pago['estado'] === 'anulado' ? 'text-decoration-line-through text-body-secondary' : '' ?>"><?= pesos($pago['monto_total']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if ($activo && (int) $socio['id'] !== Sesion::idUsuario()): ?>
    <form method="post" action="<?= direccion('/administracion/socios/' . $socio['id'] . '/eliminar') ?>" class="mt-4 text-end"
          data-confirmar="¿Eliminar a <?= escapar($socio['nombre']) ?>? Ya no podrá ingresar a la app, pero su historial se conservará y podrá reactivarlo.">
        <?= campo_seguridad() ?>
        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Eliminar socio</button>
    </form>
<?php endif; ?>
