<?php
// Campos reutilizables para crear o editar clientes.
$valor = function ($campo) use ($cliente) {
    // Si hay cliente cargado, devuelve su valor; si no, deja el campo vacio.
    return $cliente && isset($cliente->$campo) ? $cliente->$campo : '';
};
?>

<div class="form-group">
    <label>Nombre</label>
    <input type="text" name="nombre" class="form-control" value="<?= html_escape($valor('nombre')); ?>" required>
</div>

<div class="form-group">
    <label>Documento</label>
    <input type="text" name="documento" class="form-control" value="<?= html_escape($valor('documento')); ?>">
    <small class="form-text text-muted">Opcional. Usalo solo si el cliente lo entrega.</small>
</div>

<div class="form-group">
    <label>Telefono</label>
    <input type="text" name="telefono" class="form-control" value="<?= html_escape($valor('telefono')); ?>">
</div>

<div class="form-group">
    <label>Direccion</label>
    <input type="text" name="direccion" class="form-control" value="<?= html_escape($valor('direccion')); ?>">
</div>
