<?php
// Campos reutilizables para crear o editar proveedores.
$valor = function ($campo) use ($proveedor) {
    // Mantiene los valores actuales cuando se abre el modal de edicion.
    return $proveedor && isset($proveedor->$campo) ? $proveedor->$campo : '';
};
?>

<div class="form-group">
    <label>Nombre del proveedor</label>
    <input type="text" name="nombre" class="form-control" value="<?= html_escape($valor('nombre')); ?>" required>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Contacto</label>
        <input type="text" name="contacto" class="form-control" value="<?= html_escape($valor('contacto')); ?>">
    </div>

    <div class="form-group col-md-6">
        <label>Telefono</label>
        <input type="text" name="telefono" class="form-control" value="<?= html_escape($valor('telefono')); ?>">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= html_escape($valor('email')); ?>">
    </div>

    <div class="form-group col-md-6">
        <label>Direccion</label>
        <input type="text" name="direccion" class="form-control" value="<?= html_escape($valor('direccion')); ?>">
    </div>
</div>

<div class="form-group">
    <label>Observaciones</label>
    <textarea name="observaciones" class="form-control" rows="3"><?= html_escape($valor('observaciones')); ?></textarea>
</div>
