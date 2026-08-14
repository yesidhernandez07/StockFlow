<?php $this->load->view('template/header'); ?>

<!-- Vista para administrar proveedores de la empresa actual. -->
<div class="container-fluid mt-4">
    <!-- Encabezado de proveedores y acceso al formulario de registro. -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Proveedores</h1>
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearProveedor">
            <i class="fas fa-plus"></i> Agregar proveedor
        </button>
    </div>

    <!-- Listado de proveedores guardados para esta empresa. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="example1">
            <thead class="thead-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Contacto</th>
                    <th>Telefono</th>
                    <th>Email</th>
                    <th>Direccion</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proveedores as $p): ?>
                <tr>
                    <td><?= html_escape($p->nombre); ?></td>
                    <td><?= html_escape($p->contacto); ?></td>
                    <td><?= html_escape($p->telefono); ?></td>
                    <td><?= html_escape($p->email); ?></td>
                    <td><?= html_escape($p->direccion); ?></td>
                    <td style="width: 120px;">
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditarProveedor<?= (int) $p->id_proveedor; ?>" title="Editar proveedor">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a class="btn btn-danger btn-sm" href="<?= site_url('proveedores/eliminar/' . $p->id_proveedor); ?>" data-confirm="Eliminar proveedor?" title="Eliminar proveedor">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para crear proveedores. -->
<div class="modal fade" id="modalCrearProveedor" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="POST" action="<?= site_url('proveedores/guardar'); ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Agregar proveedor</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('proveedor_form_campos', ['proveedor' => NULL]); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($proveedores as $p): ?>
<!-- Modal de edicion de cada proveedor. -->
<div class="modal fade" id="modalEditarProveedor<?= (int) $p->id_proveedor; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="POST" action="<?= site_url('proveedores/actualizar/' . $p->id_proveedor); ?>">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar proveedor</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('proveedor_form_campos', ['proveedor' => $p]); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-warning">Actualizar</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<?php $this->load->view('template/footer'); ?>
