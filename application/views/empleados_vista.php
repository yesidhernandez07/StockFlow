<?php $this->load->view('template/header'); ?>

<!-- Vista de administracion de cuentas internas de la ferreteria. -->
<div class="container-fluid mt-4">
    <!-- Encabezado de la pagina y boton para abrir el formulario de creacion. -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Empleados</h1>
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearEmpleado">
            <i class="fas fa-plus"></i> Agregar empleado
        </button>
    </div>

    <!-- Tabla principal con los usuarios que pueden entrar al sistema. -->
    <!-- Tabla de usuarios creados dentro de la empresa actual. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable">
            <thead class="thead-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empleados as $e): ?>
                <tr>
                    <td><?= html_escape($e->nombre); ?></td>
                    <td><?= html_escape($e->usuario); ?></td>
                    <td><span class="badge badge-<?= $e->rol === 'Administrador' ? 'primary' : 'success'; ?>"><?= html_escape($e->rol); ?></span></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditarEmpleado<?= (int) $e->id_usuario; ?>" title="Editar nombre, usuario, rol o contrasena">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php if ((int) $e->id_usuario !== (int) $this->session->userdata('id_usuario')): ?>
                            <a class="btn btn-danger btn-sm" href="<?= site_url('empleados/eliminar/' . $e->id_usuario); ?>" data-confirm="Eliminar esta cuenta de usuario?" title="Eliminar cuenta">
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

<!-- Modal para registrar un empleado nuevo. -->
<div class="modal fade" id="modalCrearEmpleado" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= site_url('empleados/guardar'); ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Agregar empleado</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('empleado_form_campos', ['empleado' => NULL]); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($empleados as $e): ?>
<!-- Modal individual para editar cada empleado listado en la tabla. -->
<div class="modal fade" id="modalEditarEmpleado<?= (int) $e->id_usuario; ?>" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= site_url('empleados/actualizar/' . $e->id_usuario); ?>">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar empleado</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('empleado_form_campos', ['empleado' => $e]); ?>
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
