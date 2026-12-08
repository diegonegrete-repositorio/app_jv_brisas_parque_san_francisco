<?php /** @var array $noticia Noticia */ ?>
<article class="tarjeta noticia-tarjeta <?= $noticia['fijada'] ? 'noticia-fijada' : '' ?>">
    <?php if ($noticia['imagen']): ?>
        <img src="<?= direccion('subidas/noticias/' . escapar($noticia['imagen'])) ?>" alt="" loading="lazy">
    <?php elseif ($noticia['enlace_video'] || $noticia['video_archivo']): ?>
        <div class="noticia-sin-imagen"><i class="bi bi-play-circle-fill"></i></div>
    <?php else: ?>
        <div class="noticia-sin-imagen"><i class="bi bi-megaphone-fill"></i></div>
    <?php endif; ?>
    <div class="cuerpo">
        <p class="noticia-fecha mb-1">
            <?php if ($noticia['fijada']): ?><span class="etiqueta-estado por-vencer me-1"><i class="bi bi-pin-angle-fill"></i> Importante</span><?php endif; ?>
            <i class="bi bi-calendar3"></i> <?= fecha($noticia['creado_en']) ?>
        </p>
        <h3><?= escapar($noticia['titulo']) ?></h3>
        <p class="mb-3"><?= escapar(mb_strimwidth($noticia['contenido'], 0, 140, '…')) ?></p>
        <div class="mt-auto d-flex align-items-center justify-content-between">
            <a href="<?= direccion('/noticias/' . $noticia['id']) ?>" class="btn btn-outline-primary">Leer noticia</a>
            <?php if ($noticia['total_reacciones'] > 0): ?>
                <span class="text-body-secondary"><i class="bi bi-heart-fill text-danger"></i> <?= (int) $noticia['total_reacciones'] ?></span>
            <?php endif; ?>
        </div>
    </div>
</article>
