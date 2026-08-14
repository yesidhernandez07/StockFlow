<?php $this->load->view('template/header'); ?>

<!-- Vista del Super Admin para crear ferreterias y administrar sus admins. -->
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Ferreterias del sistema</h1>
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearEmpresa">
            <i class="fas fa-plus"></i> Crear ferreteria
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>NIT</th>
                    <th>Telefono</th>
                    <th>Correo</th>
                    <th>Direccion</th>
                    <th>Administradores</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empresas as $empresa): ?>
                <tr>
                    <td><?= (int) $empresa->id_empresa; ?></td>
                    <td><?= html_escape($empresa->nombre); ?></td>
                    <td><?= html_escape($empresa->nit); ?></td>
                    <td><?= html_escape(isset($empresa->telefono) ? $empresa->telefono : ''); ?></td>
                    <td><?= html_escape(isset($empresa->email) ? $empresa->email : ''); ?></td>
                    <td><?= html_escape(isset($empresa->direccion) ? $empresa->direccion : ''); ?></td>
                    <td>
                        <?php foreach ($administradores as $admin): ?>
                            <?php if ((int) $admin->id_empresa === (int) $empresa->id_empresa): ?>
                                <button type="button" class="btn btn-sm btn-outline-primary mb-1" data-toggle="modal" data-target="#modalEditarAdmin<?= (int) $admin->id_usuario; ?>" title="Editar administrador o cambiar contrasena">
                                    <?= html_escape($admin->nombre); ?>
                                </button>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </td>
                    <td style="width: 190px;">
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditarEmpresa<?= (int) $empresa->id_empresa; ?>" title="Editar ferreteria">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalCrearAdmin<?= (int) $empresa->id_empresa; ?>" title="Crear administrador">
                            <i class="fas fa-user-plus"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCrearEmpresa" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="POST" action="<?= site_url('superadmin/guardar_empresa'); ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Crear ferreteria</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('superadmin_empresa_form', ['empresa' => NULL]); ?>

                <hr>
                <h6 class="font-weight-bold text-primary">Administrador principal</h6>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Nombre</label>
                        <input type="text" name="admin_nombre" class="form-control">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Usuario</label>
                        <input type="text" name="admin_usuario" class="form-control">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Contrasena</label>
                        <input type="text" name="admin_contrasena" class="form-control">
                    </div>
                </div>
                <small class="text-muted">Puedes dejar estos campos vacios y crear el administrador despues.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($empresas as $empresa): ?>
<div class="modal fade" id="modalEditarEmpresa<?= (int) $empresa->id_empresa; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="POST" action="<?= site_url('superadmin/actualizar_empresa/' . $empresa->id_empresa); ?>">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar ferreteria</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php $this->load->view('superadmin_empresa_form', ['empresa' => $empresa]); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-warning">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalCrearAdmin<?= (int) $empresa->id_empresa; ?>" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= site_url('superadmin/guardar_admin/' . $empresa->id_empresa); ?>">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Crear administrador</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Administrador para: <strong><?= html_escape($empresa->nombre); ?></strong></p>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Usuario</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Contrasena</label>
                    <input type="text" name="contrasena" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-success">Crear administrador</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<?php foreach ($administradores as $admin): ?>
<!-- Modal para que el Super Admin cambie datos de acceso de un administrador. -->
<div class="modal fade" id="modalEditarAdmin<?= (int) $admin->id_usuario; ?>" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= site_url('superadmin/actualizar_admin/' . $admin->id_usuario); ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Editar administrador</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?= html_escape($admin->nombre); ?>" required>
                </div>
                <div class="form-group">
                    <label>Usuario</label>
                    <input type="text" name="usuario" class="form-control" value="<?= html_escape($admin->usuario); ?>" required>
                </div>
                <div class="form-group">
                    <label>Nueva contrasena</label>
                    <input type="text" name="contrasena" class="form-control">
                    <small class="form-text text-muted">Dejala vacia si solo vas a cambiar el nombre o usuario.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<?php $this->load->view('template/footer'); ?>
