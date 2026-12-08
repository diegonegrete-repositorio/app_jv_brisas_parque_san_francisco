<section class="saludo d-flex align-items-center gap-3 mb-4">
    <div class="avatar" aria-hidden="true"><?= escapar(iniciales(Sesion::nombre())) ?></div>
    <div>
        <h1 class="h2 mb-0">Panel de la directiva</h1>
        <p class="mb-0 text-body-secondary">Hola, <?= escapar(explode(' ', Sesion::nombre())[0]) ?>. Resumen de <?= escapar(periodo_texto($periodo)) ?>.</p>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="cifra"><div class="etiqueta">Socios activos</div><div class="valor"><?= $totalSocios ?></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="cifra"><div class="etiqueta">Recaudado este mes</div><div class="valor"><?= pesos($resumenMes['monto_pagado'] ?? 0) ?></div>
            <small><?= (int) ($resumenMes['cantidad_pagadas'] ?? 0) ?> cuotas pagadas</small></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="cifra alerta"><div class="etiqueta">Pendiente este mes</div><div class="valor"><?= pesos($resumenMes['monto_pendiente'] ?? 0) ?></div>
            <small><?= (int) ($resumenMes['cantidad_pendientes'] ?? 0) ?> cuotas pendientes</small></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="cifra alerta"><div class="etiqueta">Deuda total acumulada</div><div class="valor"><?= pesos($resumenTotal['monto_pendiente'] ?? 0) ?></div>
            <small><?= (int) ($resumenTotal['cantidad_pendientes'] ?? 0) ?> cuotas</small></div>
    </div>
</div>

<h2 class="mb-3">Acciones rápidas</h2>
<div class="row g-3 mb-5">
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/administracion/socios/nuevo') ?>">
            <span class="icono"><i class="bi bi-person-plus"></i></span>
            <div><strong>Ingresar socio</strong><span>Nombre, RUT y correo</span></div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/administracion/noticias/nueva') ?>">
            <span class="icono cielo"><i class="bi bi-megaphone"></i></span>
            <div><strong>Publicar noticia</strong><span>Con imagen o video</span></div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/administracion/cuotas') ?>">
            <span class="icono tierra"><i class="bi bi-cash-coin"></i></span>
            <div><strong>Cuotas</strong><span>Pagadas, pendientes y exportar a Excel</span></div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/administracion/pagos') ?>">
            <span class="icono cielo"><i class="bi bi-journal-check"></i></span>
            <div><strong>Registro de pagos</strong><span>Por fecha y medio de pago</span></div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/administracion/socios') ?>">
            <span class="icono"><i class="bi bi-people"></i></span>
            <div><strong>Lista de socios</strong><span>Buscar, eliminar, clave temporal</span></div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/administracion/socios/importar') ?>">
            <span class="icono cielo"><i class="bi bi-file-earmark-spreadsheet"></i></span>
            <div><strong>Importar socios</strong><span>Desde una planilla Excel</span></div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a class="acceso" href="<?= direccion('/noticias') ?>">
            <span class="icono"><i class="bi bi-eye"></i></span>
            <div><strong>Ver como socio</strong><span>Noticias publicadas</span></div>
        </a>
    </div>
</div>
