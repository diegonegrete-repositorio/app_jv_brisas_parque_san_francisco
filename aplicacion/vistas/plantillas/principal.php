<?php
/**
 * Plantilla general de todas las páginas.
 * Variables: $titulo, $contenido
 */
$conectado = Sesion::estaConectado();
$esAdministrador     = Sesion::esAdministrador();

// Menú: [ruta, ícono Bootstrap Icons, texto]
$menu = $esAdministrador
    ? [['/', 'house-door', 'Inicio'], ['/administracion/socios', 'people', 'Socios'], ['/administracion/cuotas', 'cash-coin', 'Cuotas'],
       ['/administracion/noticias', 'megaphone', 'Noticias'], ['/mi-cuenta', 'person-circle', 'Mi cuenta']]
    : [['/', 'house-door', 'Inicio'], ['/noticias', 'newspaper', 'Noticias'], ['/mis-cuotas', 'wallet2', 'Mis cuotas'],
       ['/mi-cuenta', 'person-circle', 'Mi cuenta']];
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1a4b20">
    <title><?= escapar($titulo ?? 'Inicio') ?> · <?= escapar(configuracion('aplicacion.nombre_corto')) ?></title>
    <!-- Logo de la junta como ícono de la pestaña y del celular -->
    <link rel="icon" href="<?= recurso('imagenes/icono_64.png') ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= recurso('imagenes/icono_apple_180.png') ?>">
    <link rel="manifest" href="<?= direccion('manifest.webmanifest') ?>">
    <!-- Librerías guardadas dentro del proyecto (funcionan sin internet) -->
    <link rel="stylesheet" href="<?= recurso('librerias/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= recurso('librerias/iconos/bootstrap-icons.min.css') ?>">
    <!-- Estilos: los comunes (carpeta base) y el propio de esta página (carpeta paginas) -->
<?= $hojasDeEstilo ?>
    <script>
        // Aplica el tamaño de letra elegido antes de dibujar la página
        document.documentElement.dataset.letra = localStorage.getItem('jv-letra') || 'normal';
    </script>
</head>
<body class="<?= $conectado ? 'con-sesion' : 'sin-sesion' ?>">

<a class="saltar-contenido" href="#contenido">Saltar al contenido</a>

<header class="encabezado">
    <div class="container d-flex align-items-center gap-3 py-2">
        <a href="<?= direccion('/') ?>" class="marca text-decoration-none">
            <img src="<?= recurso('imagenes/logo_junta.png') ?>" alt="" width="56" height="56">
            <span>
                <strong>Junta de Vecinos, <span class="text-nowrap">Brisas del Parque</span> <span class="text-nowrap">San Francisco</span></strong>
            </span>
        </a>

        <div class="ms-auto d-flex align-items-center gap-2">
            <div class="tamano-letra" role="group" aria-label="Tamaño de la letra">
                <button type="button" class="btn boton-claro" data-cambiar-letra="menos" title="Letra más pequeña" aria-label="Letra más pequeña">A−</button>
                <button type="button" class="btn boton-claro" data-cambiar-letra="mas" title="Letra más grande" aria-label="Letra más grande">A+</button>
            </div>
            <?php if ($conectado): ?>
                <form method="post" action="<?= direccion('/salir') ?>" class="d-none d-md-block">
                    <?= campo_seguridad() ?>
                    <button class="btn boton-claro"><i class="bi bi-box-arrow-right"></i> Salir</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($conectado): ?>
        <!-- Menú superior (computador y tablet) -->
        <nav class="menu-superior d-none d-md-block" aria-label="Menú principal">
            <div class="container">
                <ul class="nav">
                    <?php foreach ($menu as [$ruta, $icono, $texto]): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= activo($ruta) ?>" href="<?= direccion($ruta) ?>">
                                <i class="bi bi-<?= $icono ?>"></i> <?= $texto ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
    <?php endif; ?>
</header>

<!-- Aviso que aparece un momento al cambiar el tamaño de letra (lo leen también los lectores de pantalla) -->
<div id="aviso-letra" class="aviso-letra" role="status" aria-live="polite"></div>

<main id="contenido" class="container py-4">
    <?php require BASE_PATH . '/aplicacion/vistas/parciales/mensajes.php'; ?>
    <?= $contenido ?>
</main>

<footer class="pie">
    <div class="container text-center">
        <p class="mb-1"><strong><?= escapar(configuracion('aplicacion.nombre')) ?></strong></p>
        <p class="mb-0"><?= escapar(configuracion('aplicacion.personalidad')) ?> · <?= escapar(configuracion('aplicacion.comuna')) ?></p>
        <?php if ($conectado): ?>
            <form method="post" action="<?= direccion('/salir') ?>" class="d-md-none mt-3">
                <?= campo_seguridad() ?>
                <button class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
            </form>
        <?php endif; ?>
    </div>
</footer>

<?php if ($conectado): ?>
    <!-- Menú inferior tipo app (celulares) -->
    <nav class="menu-inferior d-md-none" aria-label="Menú principal">
        <?php foreach ($menu as [$ruta, $icono, $texto]): ?>
            <a class="<?= activo($ruta) ?>" href="<?= direccion($ruta) ?>">
                <i class="bi bi-<?= $icono ?>"></i><span><?= $texto ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<script src="<?= recurso('librerias/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= recurso('javascript/aplicacion.js') ?>"></script>
</body>
</html>
