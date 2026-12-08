<?php
/**
 * Campos del formulario de socio, compartidos por "Ingresar socio" y "Editar socio".
 * Variable opcional: $socio (datos actuales, al editar).
 */
$actual = $socio ?? [];
if (isset($actual['rut'])) {
    $actual['rut'] = rut_formato($actual['rut']); // mostrar con puntos y guion
}
// Muestra lo recién escrito (si hubo error) o, si no, el dato guardado
$valor = fn (string $campo) => valor_anterior($campo, (string) ($actual[$campo] ?? ''));
?>
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre completo *</label>
    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $valor('nombre') ?>" required autofocus>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="rut" class="form-label">RUT *</label>
        <input type="text" class="form-control" id="rut" name="rut"
               value="<?= $valor('rut') ?>"
               placeholder="12.345.678-5" required data-rut>
    </div>
    <div class="col-md-6 mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="tel" class="form-control" id="telefono" name="telefono" value="<?= $valor('telefono') ?>" placeholder="+56 9 ...">
    </div>
</div>
<div class="mb-3">
    <label for="correo" class="form-label">Correo electrónico</label>
    <input type="email" class="form-control" id="correo" name="correo" value="<?= $valor('correo') ?>">
    <?php if (!$actual): ?>
        <div class="form-text">Si tiene correo, se le enviará su clave temporal automáticamente.</div>
    <?php endif; ?>
</div>
<div class="mb-3">
    <label for="direccion" class="form-label">Dirección</label>
    <input type="text" class="form-control" id="direccion" name="direccion" value="<?= $valor('direccion') ?>">
</div>
<div class="mb-4">
    <label for="rol" class="form-label">Tipo de usuario</label>
    <select class="form-select" id="rol" name="rol">
        <option value="socio">Socio</option>
        <option value="administrador" <?= $valor('rol') === 'administrador' ? 'selected' : '' ?>>Directiva (administrador)</option>
    </select>
    <div class="form-text">La directiva puede administrar socios, cuotas y noticias.</div>
</div>
