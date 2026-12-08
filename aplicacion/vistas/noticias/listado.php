<h1 class="mb-4"><i class="bi bi-newspaper"></i> Noticias</h1>

<?php if (!$noticias): ?>
    <div class="tarjeta text-center py-5"><p class="mb-0 fs-5">Aún no hay noticias publicadas.</p></div>
<?php endif; ?>

<div class="row g-4">
    <?php foreach ($noticias as $noticia): ?>
        <div class="col-md-6 col-lg-4"><?php require BASE_PATH . '/aplicacion/vistas/parciales/noticia_tarjeta.php'; ?></div>
    <?php endforeach; ?>
</div>

<?php if ($paginas > 1): ?>
    <nav class="d-flex justify-content-between mt-4" aria-label="Más noticias">
        <?php if ($pagina > 1): ?>
            <a class="btn btn-outline-primary" href="<?= direccion('/noticias?pagina=' . ($pagina - 1)) ?>"><i class="bi bi-arrow-left"></i> Más recientes</a>
        <?php else: ?><span></span><?php endif; ?>
        <?php if ($pagina < $paginas): ?>
            <a class="btn btn-outline-primary" href="<?= direccion('/noticias?pagina=' . ($pagina + 1)) ?>">Anteriores <i class="bi bi-arrow-right"></i></a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
