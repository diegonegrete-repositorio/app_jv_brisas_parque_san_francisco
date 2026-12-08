<article class="mx-auto" style="max-width:820px">
    <a href="<?= direccion('/noticias') ?>" class="btn btn-link px-0 mb-2"><i class="bi bi-arrow-left"></i> Volver a noticias</a>

    <?php if (Sesion::esAdministrador()): ?>
        <a href="<?= direccion('/administracion/noticias/' . $noticia['id'] . '/editar') ?>" class="btn btn-outline-primary float-end ms-2"><i class="bi bi-pencil-square"></i> Editar</a>
    <?php endif; ?>
    <h1><?= escapar($noticia['titulo']) ?></h1>
    <p class="noticia-fecha mb-4">
        <i class="bi bi-calendar3"></i> <?= fecha($noticia['creado_en']) ?>
        <?php if ($noticia['autor']): ?> · Publicado por la directiva<?php endif; ?>
    </p>

    <?php if ($noticia['imagen']): ?>
        <img src="<?= direccion('subidas/noticias/' . escapar($noticia['imagen'])) ?>" alt="" class="img-fluid rounded-4 mb-4 w-100">
    <?php endif; ?>

    <div class="noticia-contenido mb-4"><?= escapar($noticia['contenido']) ?></div>

    <?php if ($noticia['video_archivo']): ?>
        <video src="<?= direccion('subidas/noticias/' . escapar($noticia['video_archivo'])) ?>" controls preload="metadata" playsinline class="w-100 rounded-4 mb-4">
            Su navegador no puede mostrar este video.
        </video>
    <?php endif; ?>

    <?php if ($video = enlace_video_youtube($noticia['enlace_video'])): ?>
        <div class="video-contenedor mb-4">
            <iframe src="<?= escapar($video) ?>" title="Video de la noticia" loading="lazy"
                    allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    <?php endif; ?>

    <section id="reacciones" class="tarjeta">
        <h2 class="h5 mb-3">¿Qué le pareció esta noticia?</h2>
        <form method="post" action="<?= direccion('/noticias/' . $noticia['id'] . '/reaccionar') ?>" class="form-reaccion reacciones">
            <?= campo_seguridad() ?>
            <?php foreach (Noticia::REACCIONES as $tipo => $reaccion): ?>
                <button type="submit" name="tipo" value="<?= $tipo ?>"
                        class="boton-reaccion <?= $miReaccion === $tipo ? 'marcada' : '' ?>"
                        aria-pressed="<?= $miReaccion === $tipo ? 'true' : 'false' ?>">
                    <span class="emoji" aria-hidden="true"><?= $reaccion['emoji'] ?></span>
                    <span><?= $reaccion['texto'] ?></span>
                    <strong class="cantidad"><?= $conteo[$tipo] ?></strong>
                </button>
            <?php endforeach; ?>
        </form>
    </section>
</article>
