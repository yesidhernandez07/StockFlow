<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>StockFlow - Super Admin</title>
    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
</head>
<body id="page-top">
<!-- Panel global para administrar todas las ferreterias del sistema. -->
<div id="wrapper">
    <!-- Menu lateral exclusivo del Super Admin. -->
    <ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo site_url('dashboard'); ?>">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-crown"></i>
            </div>
            <div class="sidebar-brand-text mx-3">StockFlow</div>
        </a>

        <hr class="sidebar-divider my-0">
        <li class="nav-item active">
            <a class="nav-link" href="<?php echo site_url('dashboard'); ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Panel global</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Sistema</div>

        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('superadmin/empresas'); ?>">
                <i class="fas fa-store"></i>
                <span>Ferreterias</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('perfil'); ?>">
                <i class="fas fa-user"></i>
                <span>Mi perfil</span>
            </a>
        </li>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <!-- Barra superior sin ferreteria fija porque es una cuenta global. -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <div class="mr-auto">
                    <span class="font-weight-bold text-gray-800">Panel Super Admin</span>
                </div>
                <div class="mr-3">
                    <?php $this->load->view('template/usuario_badge'); ?>
                </div>
                <a href="<?php echo site_url('login/salir'); ?>" class="btn btn-danger btn-sm" data-confirm="Seguro que deseas cerrar sesion?">
                    <i class="fas fa-sign-out-alt"></i> Cerrar sesion
                </a>
            </nav>

            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-3 mb-sm-0 text-gray-800">Control global del sistema</h1>
                    <a href="<?php echo site_url('superadmin/empresas'); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Crear ferreteria
                    </a>
                </div>

                <!-- Tarjetas de resumen global del sistema. -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ferreterias</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_empresas; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Usuarios</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_usuarios; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Administradores</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_admins; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cajeros</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_cajeros; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ultimas ferreterias creadas para seguimiento rapido. -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Ferreterias recientes</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>NIT</th>
                                        <th>Telefono</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($empresas_recientes as $empresa): ?>
                                    <tr>
                                        <td><?= (int) $empresa->id_empresa; ?></td>
                                        <td><?= html_escape($empresa->nombre); ?></td>
                                        <td><?= html_escape($empresa->nit); ?></td>
                                        <td><?= html_escape(isset($empresa->telefono) ? $empresa->telefono : ''); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="stockflowConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Confirmar accion</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p class="stockflow-confirm-message mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary stockflow-confirm-ok">Continuar</button>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/sb-admin-2.min.js'); ?>"></script>
<script>
// Usa una ventana propia del sistema en vez del confirm del navegador.
$(document).on('click', '[data-confirm]', function (e) {
    e.preventDefault();
    var enlace = this;
    var modal = $('#stockflowConfirmModal');
    modal.find('.stockflow-confirm-message').text(enlace.getAttribute('data-confirm'));
    modal.find('.stockflow-confirm-ok').off('click').on('click', function () {
        window.location.href = enlace.href;
    });
    modal.modal('show');
});
</script>
<?php $this->load->view('template/url_oculta'); ?>
</body>
</html>
