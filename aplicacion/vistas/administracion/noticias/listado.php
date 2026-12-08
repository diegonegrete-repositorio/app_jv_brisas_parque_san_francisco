<?php
/**
 * Lista de noticias para la directiva: editar, fijar, eliminar y ver reacciones.
 * Recibe $noticias, $pagina, $paginas y $total.
 */
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="mb-0 me-auto"><i class="bi bi-megaphone"></i> Noticias publicadas <small class="text-body-secondary fs-5">(<?= $total ?>)</small></h1>
    <a href="<?= direccion('/administracion/noticias/nueva') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Publicar noticia</a>
</div>

<?php foreach ($noticias as $noticia): ?>
    <div class="tarjeta mb-3 <?= $noticia['fijada'] ? 'noticia-fijada' : '' ?>">
        <div class="d-flex flex-wrap align-items-start gap-3">
            <div class="me-auto" style="min-width:0">
                <?php if ($noticia['fijada']): ?><span class="etiqueta-estado por-vencer"><i class="bi bi-pin-angle-fill"></i> Fijada</span><?php endif; ?>
                <h2 class="h5 mt-1 mb-1"><a href="<?= direccion('/noticias/' . $noticia['id']) ?>" class="text-reset"><?= escapar($noticia['titulo']) ?></a></h2>
                <p class="mb-2 text-body-secondary">
                    <i class="bi bi-calendar3"></i> <?= fecha($noticia['creado_en']) ?>
                    <?php if ($noticia['imagen']): ?> · <i class="bi bi-image"></i> Imagen<?php endif; ?>
                    <?php if ($noticia['enlace_video'] || $noticia['video_archivo']): ?> · <i class="bi bi-camera-video"></i> Video<?php endif; ?>
                    <?php if ($noticia['avisada_en']): ?> · <i class="bi bi-envelope-check"></i> Avisada por correo<?php endif; ?>
                </p>
                <div class="d-flex flex-wrap gap-3" aria-label="Reacciones">
                    <?php foreach (Noticia::REACCIONES as $tipo => $reaccion): ?>
                        <span title="<?= $reaccion['texto'] ?>"><?= $reaccion['emoji'] ?> <strong><?= $noticia['reacciones'][$tipo] ?></strong></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= direccion('/administracion/noticias/' . $noticia['id'] . '/editar') ?>" class="btn btn-outline-primary"><i class="bi bi-pencil-square"></i> Editar</a>
                <form method="post" action="<?= direccion('/administracion/noticias/' . $noticia['id'] . '/fijar') ?>">
                    <?= campo_seguridad() ?>
                    <button class="btn btn-outline-primary"><i class="bi bi-pin-angle"></i> <?= $noticia['fijada'] ? 'Soltar' : 'Fijar' ?></button>
                </form>
                <form method="post" action="<?= direccion('/administracion/noticias/' . $noticia['id'] . '/eliminar') ?>"
                      data-confirmar="¿Eliminar la noticia «<?= escapar($noticia['titulo']) ?>»? No se puede deshacer.">
                    <?= campo_seguridad() ?>
                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i><span class="visually-hidden">Eliminar</span></button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (!$noticias): ?><div class="tarjeta text-center py-4">Aún no hay noticias. ¡Publique la primera!</div><?php endif; ?>

<?php if ($paginas > 1): ?>
    <nav class="d-flex justify-content-between mt-3" aria-label="Páginas">
        <?php if ($pagina > 1): ?>
            <a class="btn btn-outline-primary" href="<?= direccion('/administracion/noticias?pagina=' . ($pagina - 1)) ?>"><i class="bi bi-arrow-left"></i> Más recientes</a>
        <?php else: ?><span></span><?php endif; ?>
        <span class="align-self-center">Página <?= $pagina ?> de <?= $paginas ?></span>
        <?php if ($pagina < $paginas): ?>
            <a class="btn btn-outline-primary" href="<?= direccion('/administracion/noticias?pagina=' . ($pagina + 1)) ?>">Anteriores <i class="bi bi-arrow-right"></i></a>
        <?php else: ?><span></span><?php endif; ?>
    </nav>
<?php endif; ?>
