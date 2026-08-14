<?php
// Campos reutilizables para crear o editar ferreterias desde Super Admin.
$valor = function ($campo) use ($empresa) {
    // Si se edita una empresa, precarga sus datos en el formulario.
    return $empresa && isset($empresa->$campo) ? $empresa->$campo : '';
};
?>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Nombre de la ferreteria</label>
        <input type="text" name="nombre" class="form-control" value="<?= html_escape($valor('nombre')); ?>" required>
    </div>

    <div class="form-group col-md-6">
        <label>NIT</label>
        <input type="text" name="nit" class="form-control" value="<?= html_escape($valor('nit')); ?>">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Telefono</label>
        <input type="text" name="telefono" class="form-control" value="<?= html_escape($valor('telefono')); ?>">
    </div>

    <div class="form-group col-md-6">
        <label>Correo</label>
        <input type="email" name="email" class="form-control" value="<?= html_escape($valor('email')); ?>" placeholder="correo@empresa.com">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-12">
        <label>Direccion</label>
        <input type="text" name="direccion" class="form-control" value="<?= html_escape($valor('direccion')); ?>">
    </div>
</div>
