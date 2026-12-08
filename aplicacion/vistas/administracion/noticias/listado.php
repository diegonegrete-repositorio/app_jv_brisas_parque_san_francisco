<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="mb-0 me-auto"><i class="bi bi-megaphone"></i> Noticias publicadas</h1>
    <a href="<?= direccion('/administracion/noticias/nueva') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Publicar noticia</a>
</div>

<div class="tarjeta p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Fecha</th><th>Título</th><th>Contenido</th><th>Reacciones</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($noticias as $noticia): ?>
                <tr>
                    <td class="text-nowrap"><?= fecha($noticia['creado_en']) ?></td>
                    <td><a href="<?= direccion('/noticias/' . $noticia['id']) ?>"><strong><?= escapar($noticia['titulo']) ?></strong></a></td>
                    <td>
                        <?php if ($noticia['imagen']): ?><span class="badge text-bg-light border"><i class="bi bi-image"></i> Imagen</span><?php endif; ?>
                        <?php if ($noticia['enlace_video']): ?><span class="badge text-bg-light border"><i class="bi bi-youtube"></i> Video</span><?php endif; ?>
                    </td>
                    <td><?= (int) $noticia['total_reacciones'] ?></td>
                    <td class="text-end">
                        <form method="post" action="<?= direccion('/administracion/noticias/' . $noticia['id'] . '/eliminar') ?>" class="d-inline"
                              data-confirmar="¿Eliminar la noticia «<?= escapar($noticia['titulo']) ?>»?">
                            <?= campo_seguridad() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$noticias): ?><tr><td colspan="5" class="text-center py-4">Aún no hay noticias.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
