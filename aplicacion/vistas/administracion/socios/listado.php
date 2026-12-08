<?php
/** Listado de socios activos, con búsqueda, filtros y exportación. */
$parametrosDireccion = fn (array $cambios = []) => http_build_query(array_filter(array_merge(
    ['buscar' => $buscar, 'filtro' => $filtro === 'todos' ? '' : $filtro], $cambios
)));
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="mb-0 me-auto"><i class="bi bi-people"></i> Socios <small class="text-body-secondary fs-5">(<?= $resultado['total'] ?>)</small></h1>
    <a href="<?= direccion('/administracion/socios/importar') ?>" class="btn btn-outline-primary"><i class="bi bi-file-earmark-spreadsheet"></i> Importar Excel</a>
    <a href="<?= direccion('/administracion/socios/nuevo') ?>" class="btn btn-primary"><i class="bi bi-person-plus"></i> Ingresar socio</a>
</div>

<form class="tarjeta mb-3 d-flex gap-2" method="get" action="<?= direccion('/administracion/socios') ?>" role="search">
    <input type="hidden" name="filtro" value="<?= escapar($filtro) ?>">
    <label for="buscar" class="visually-hidden">Buscar socio</label>
    <input type="search" class="form-control" id="buscar" name="buscar" value="<?= escapar($buscar) ?>" placeholder="Buscar por nombre, RUT o correo">
    <button class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
</form>

<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <ul class="nav nav-pills grandes me-auto">
        <?php foreach (ControladorAdministracionSocios::FILTROS as $valorFiltro => $textoFiltro): ?>
            <li class="nav-item">
                <a class="nav-link <?= $filtro === $valorFiltro ? 'active' : '' ?>"
                   href="<?= direccion('/administracion/socios?' . $parametrosDireccion(['filtro' => $valorFiltro === 'todos' ? '' : $valorFiltro, 'pagina' => ''])) ?>"><?= $textoFiltro ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="<?= direccion('/administracion/socios/exportar?' . $parametrosDireccion()) ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Exportar a Excel</a>
    <a href="<?= direccion('/administracion/socios/eliminados') ?>" class="btn btn-outline-secondary"><i class="bi bi-person-x"></i> Eliminados (<?= $totalEliminados ?>)</a>
</div>

<div class="tarjeta p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
            <tr><th>Nombre</th><th>RUT</th><th>Correo</th><th>Teléfono</th><th>Estado</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($resultado['filas'] as $socio): ?>
                <tr>
                    <td>
                        <a href="<?= direccion('/administracion/socios/' . $socio['id']) ?>"><strong><?= escapar($socio['nombre']) ?></strong></a>
                        <?php if ($socio['rol'] === 'administrador'): ?><span class="badge text-bg-success">Directiva</span><?php endif; ?>
                        <div class="small text-body-secondary"><?= escapar($socio['direccion']) ?></div>
                    </td>
                    <td class="text-nowrap"><?= escapar(rut_formato($socio['rut'])) ?></td>
                    <td><?= $socio['correo'] ? escapar($socio['correo']) : '<span class="text-body-secondary">Sin correo</span>' ?></td>
                    <td class="text-nowrap"><?= escapar($socio['telefono']) ?></td>
                    <td class="text-nowrap">
                        <?php if ($socio['cuotas_pendientes'] > 0): ?>
                            <span class="etiqueta-estado vencida"><?= (int) $socio['cuotas_pendientes'] ?> pendientes · <?= pesos($socio['deuda']) ?></span>
                        <?php else: ?>
                            <span class="etiqueta-estado pagada">Al día</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= direccion('/administracion/socios/' . $socio['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-person-vcard"></i> Ver ficha</a>
                        <a href="<?= direccion('/administracion/socios/' . $socio['id'] . '/editar') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$resultado['filas']): ?>
                <tr><td colspan="6" class="text-center py-4">No se encontraron socios.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($resultado['paginas'] > 1): ?>
    <nav class="mt-4" aria-label="Páginas">
        <ul class="pagination pagination-lg flex-wrap">
            <?php for ($numeroPagina = 1; $numeroPagina <= $resultado['paginas']; $numeroPagina++): ?>
                <li class="page-item <?= $numeroPagina === $pagina ? 'active' : '' ?>">
                    <a class="page-link" href="<?= direccion('/administracion/socios?' . $parametrosDireccion(['pagina' => $numeroPagina])) ?>"><?= $numeroPagina ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
