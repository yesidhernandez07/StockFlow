<?php
// Campos reutilizables para crear o editar productos.
$es_edicion = !empty($producto);
$valor = function ($campo, $default = '') use ($producto, $es_edicion) {
    // En edicion muestra el valor guardado; en creacion usa el valor por defecto.
    return $es_edicion && isset($producto->$campo) ? $producto->$campo : $default;
};
?>

<div class="form-row">
    <div class="form-group col-md-8">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= html_escape($valor('nombre')); ?>" required>
    </div>

    <div class="form-group col-md-4">
        <label>Categoria</label>
        <select name="id_categoria" class="form-control">
            <option value="">Seleccione...</option>
            <!-- Solo se reciben categorias ya filtradas por la empresa activa. -->
            <?php foreach ($categorias as $c): ?>
                <option value="<?= (int) $c->id_categoria; ?>" <?= (int) $valor('id_categoria') === (int) $c->id_categoria ? 'selected' : ''; ?>>
                    <?= html_escape($c->nombre); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <small class="form-text text-muted">Si no aparece, escribela abajo.</small>
    </div>
</div>

<div class="form-group">
    <label>Nueva categoria</label>
    <input type="text" name="nueva_categoria" class="form-control" placeholder="Ej: Herramientas, Pinturas, Electricidad">
    <small class="form-text text-muted">Usa este campo solo si la categoria todavia no existe.</small>
</div>

<div class="form-group">
    <label>Descripcion</label>
    <textarea name="descripcion" class="form-control" rows="2"><?= html_escape($valor('descripcion')); ?></textarea>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="<?= html_escape($valor('stock', 0)); ?>" min="0" required>
    </div>

    <div class="form-group col-md-3">
        <label>Stock minimo</label>
        <input type="number" name="stock_minimo" class="form-control" value="<?= html_escape($valor('stock_minimo', 5)); ?>" min="0" required>
    </div>

    <div class="form-group col-md-3">
        <label>Precio compra</label>
        <input type="number" name="precio_compra" class="form-control" value="<?= html_escape($valor('precio_compra', 0)); ?>" min="0" step="0.01" required>
    </div>

    <div class="form-group col-md-3">
        <label>Precio venta</label>
        <input type="number" name="precio_venta" class="form-control" value="<?= html_escape($valor('precio_venta', 0)); ?>" min="0" step="0.01" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label>Unidad de venta</label>
        <input type="text" name="unidad_medida" class="form-control" value="<?= html_escape($valor('unidad_medida', 'Unidad')); ?>" placeholder="Unidad, bulto, kg, metro">
        <small class="form-text text-muted">Ej: bulto para arena, kg para cemento por peso.</small>
    </div>

    <div class="form-group col-md-4">
        <label>Proveedor sugerido</label>
        <input type="text" name="proveedor_sugerido" class="form-control" value="<?= html_escape($valor('proveedor_sugerido')); ?>">
    </div>

    <div class="form-group col-md-5">
        <label>Imagen</label>
        <input type="file" name="imagen" class="form-control-file" accept="image/jpeg,image/png,image/webp">
        <?php if ($es_edicion && !empty($producto->imagen)): ?>
            <small class="form-text text-muted">Si subes otra imagen, reemplaza la actual.</small>
        <?php endif; ?>
    </div>
</div>
