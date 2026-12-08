<a href="<?= direccion('/administracion/socios') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a socios</a>
<h1 class="mb-2"><i class="bi bi-person-x"></i> Socios eliminados</h1>
<p class="lead mb-4">Estos socios no pueden ingresar a la app. Su historial de pagos se conserva y puede reactivarlos cuando quiera.</p>

<div class="tarjeta p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nombre</th><th>RUT</th><th>Correo</th><th>Eliminado el</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($socios as $socio): ?>
                <tr>
                    <td><a href="<?= direccion('/administracion/socios/' . $socio['id']) ?>"><strong><?= escapar($socio['nombre']) ?></strong></a></td>
                    <td class="text-nowrap"><?= escapar(rut_formato($socio['rut'])) ?></td>
                    <td><?= $socio['correo'] ? escapar($socio['correo']) : '<span class="text-body-secondary">Sin correo</span>' ?></td>
                    <td class="text-nowrap"><?= fecha($socio['eliminado_en']) ?></td>
                    <td class="text-end">
                        <form method="post" action="<?= direccion('/administracion/socios/' . $socio['id'] . '/reactivar') ?>"
                              data-confirmar="¿Reactivar a <?= escapar($socio['nombre']) ?>?">
                            <?= campo_seguridad() ?>
                            <button class="btn btn-sm btn-outline-primary text-nowrap"><i class="bi bi-arrow-counterclockwise"></i> Reactivar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$socios): ?><tr><td colspan="5" class="text-center py-4">No hay socios eliminados.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
