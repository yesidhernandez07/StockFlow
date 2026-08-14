<?php
$valor = function ($campo, $default = '') use ($empleado) {
    return $empleado && isset($empleado->$campo) ? $empleado->$campo : $default;
};
?>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= html_escape($valor('nombre')); ?>" required>
    </div>

    <div class="form-group col-md-6">
        <label>Usuario</label>
        <input type="text" name="usuario" class="form-control" value="<?= html_escape($valor('usuario')); ?>" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Rol</label>
        <select name="rol" class="form-control" required>
            <option value="Cajero" <?= $valor('rol', 'Cajero') === 'Cajero' ? 'selected' : ''; ?>>Cajero</option>
            <option value="Administrador" <?= $valor('rol') === 'Administrador' ? 'selected' : ''; ?>>Administrador</option>
        </select>
    </div>

    <div class="form-group col-md-6">
        <label>Contrasena</label>
        <input type="text" name="contrasena" class="form-control" <?= $empleado ? '' : 'required'; ?>>
        <?php if ($empleado): ?>
            <small class="form-text text-muted">Dejala vacia para conservar la actual.</small>
        <?php endif; ?>
    </div>
</div>
