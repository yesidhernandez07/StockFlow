<?php $this->load->view('template/header'); ?>

<!-- Vista de inventario: lista productos y permite cambios al administrador. -->
<div class="container-fluid mt-4">

    <!-- Encabezado de productos y boton de creacion para administradores. -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Productos</h1>

        <?php if ($this->session->userdata('rol') == 'Administrador'): ?>
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearProducto">
                <i class="fas fa-plus"></i> Agregar producto
            </button>
        <?php endif; ?>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success"><?= html_escape($mensaje); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= html_escape($error); ?></div>
    <?php endif; ?>

    <!-- Buscador rapido para filtrar productos por nombre. -->
    <input type="text" id="buscarProducto" class="form-control mb-3" placeholder="Buscar producto...">

    <!-- Tabla de inventario con colores para identificar niveles de stock. -->
    <!-- Tabla principal de productos con estado de stock. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="example1">
            <thead class="thead-dark">
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Categoria</th>
                    <th>Stock</th>
                    <th>Minimo</th>
                    <th>Unidad</th>
                    <th>Precio venta</th>

                    <?php if ($this->session->userdata('rol') == 'Administrador'): ?>
                        <th>Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr class="producto-row">
                    <td style="width: 86px;">
                        <?php if (!empty($p->imagen)): ?>
                            <img src="<?= base_url($p->imagen); ?>" alt="<?= html_escape($p->nombre); ?>" class="img-thumbnail" style="width: 64px; height: 64px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-light border text-muted d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                                <i class="fas fa-box"></i>
                            </div>
                        <?php endif; ?>
                    </td>

                    <td class="nombre-producto"><?= html_escape($p->nombre); ?></td>
                    <td><?= html_escape($p->categoria ?: 'Sin categoria'); ?></td>
                    <td class="<?= (int) $p->stock <= (int) $p->stock_minimo ? 'table-danger' : ((int) $p->stock <= ((int) $p->stock_minimo + 3) ? 'table-warning' : ''); ?>">
                        <?= (int) $p->stock; ?>
                        <?php if ((int) $p->stock <= (int) $p->stock_minimo): ?>
                            <span class="badge badge-danger ml-1">Bajo</span>
                        <?php elseif ((int) $p->stock <= ((int) $p->stock_minimo + 3)): ?>
                            <span class="badge badge-warning ml-1">Por agotarse</span>
                        <?php else: ?>
                            <span class="badge badge-success ml-1">Bien</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int) $p->stock_minimo; ?></td>
                    <td><?= html_escape($p->unidad_medida ?: 'Unidad'); ?></td>
                    <td>$<?= number_format((float) $p->precio_venta, 2); ?></td>

                    <?php if ($this->session->userdata('rol') == 'Administrador'): ?>
                    <td style="width: 170px;">
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditarProducto<?= (int) $p->id_producto; ?>" title="Editar producto">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a href="<?= site_url('productos/eliminar/' . $p->id_producto); ?>"
                           class="btn btn-danger btn-sm"
                           data-confirm="Seguro que deseas eliminar este producto?"
                           title="Eliminar producto">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php if ($this->session->userdata('rol') == 'Administrador'): ?>
<!-- Modal para crear productos nuevos. -->
<div class="modal fade" id="modalCrearProducto" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" action="<?= site_url('productos/guardar'); ?>" method="POST" enctype="multipart/form-data">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Agregar producto</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <?php $this->load->view('producto_form_campos', ['producto' => NULL, 'categorias' => $categorias]); ?>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($productos as $p): ?>
<!-- Modal de edicion para cada producto existente. -->
<div class="modal fade" id="modalEditarProducto<?= (int) $p->id_producto; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" action="<?= site_url('productos/actualizar/' . $p->id_producto); ?>" method="POST" enctype="multipart/form-data">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar producto</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <?php $this->load->view('producto_form_campos', ['producto' => $p, 'categorias' => $categorias]); ?>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Actualizar</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Filtra las filas de productos mientras el usuario escribe.
    const buscador = document.getElementById("buscarProducto");

    buscador.addEventListener("keyup", function () {
        const filtro = this.value.toLowerCase();
        const filas = document.querySelectorAll(".producto-row");

        filas.forEach(function (fila) {
            const nombre = fila.querySelector(".nombre-producto").textContent.toLowerCase();
            fila.style.display = nombre.includes(filtro) ? "" : "none";
        });
    });
});
</script>

<?php $this->load->view('template/footer'); ?>
