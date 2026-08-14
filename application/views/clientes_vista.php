<?php $this->load->view('template/header'); ?>

<!-- Vista principal para listar, crear, editar y eliminar clientes de la empresa. -->
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Clientes</h1>
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearCliente">
            <i class="fas fa-plus"></i> Agregar cliente
        </button>
    </div>

    <!-- Tabla de clientes; el controlador ya excluye el cliente interno GENERAL. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="example1">
            <thead class="thead-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Telefono</th>
                    <th>Direccion</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?= html_escape($c->nombre); ?></td>
                    <td><?= html_escape($c->documento); ?></td>
                    <td><?= html_escape($c->telefono); ?></td>
                    <td><?= html_escape($c->direccion); ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditarCliente<?= (int) $c->id_cliente; ?>" title="Editar cliente">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php if ($c->documento !== 'GENERAL'): ?>
                            <a class="btn btn-danger btn-sm" href="<?= site_url('clientes/eliminar/' . $c->id_cliente); ?>" data-confirm="Eliminar cliente?" title="Eliminar cliente">
                                <i class="fas fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para registrar un cliente nuevo. -->
<div class="modal fade" id="modalCrearCliente" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= site_url('clientes/guardar'); ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Agregar cliente</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('cliente_form_campos', ['cliente' => NULL]); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($clientes as $c): ?>
<!-- Modal de edicion generado para cada cliente listado. -->
<div class="modal fade" id="modalEditarCliente<?= (int) $c->id_cliente; ?>" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= site_url('clientes/actualizar/' . $c->id_cliente); ?>">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar cliente</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('cliente_form_campos', ['cliente' => $c]); ?>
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
