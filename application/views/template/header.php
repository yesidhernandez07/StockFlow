<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>StockFlow</title>

    <!-- Bootstrap y SB Admin -->
    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">

    <style>
        .modal-dialog {
            margin-top: 1rem;
            margin-bottom: 1rem;
        }

        .modal-content {
            max-height: calc(100vh - 2rem);
        }

        .modal-header,
        .modal-footer {
            padding: 0.75rem 1rem;
        }

        .modal-title {
            font-size: 1.05rem;
        }

        .modal-body {
            overflow-y: auto;
            padding: 0.9rem 1rem;
        }

        .modal-body .form-group {
            margin-bottom: 0.75rem;
        }

        .modal-body label {
            font-size: 0.88rem;
            margin-bottom: 0.25rem;
        }

        .modal-body .form-control {
            height: calc(1.5em + 0.65rem + 2px);
            padding: 0.3rem 0.65rem;
            font-size: 0.92rem;
        }

        .modal-body textarea.form-control {
            height: auto;
            min-height: 58px;
        }

        .modal-body .form-text,
        .modal-body small {
            font-size: 0.76rem;
        }

        .modal-header,
        .modal-footer {
            flex-shrink: 0;
        }

        @media (max-height: 720px) {
            .modal-dialog {
                margin-top: 0.5rem;
                margin-bottom: 0.5rem;
            }

            .modal-content {
                max-height: calc(100vh - 1rem);
            }

            .modal-body {
                padding-top: 0.7rem;
                padding-bottom: 0.7rem;
            }
        }
    </style>
</head>

<body id="page-top">
<div id="wrapper">
<?php if ($this->session->userdata('logged_in')): ?>
    <?php
        // Detecta la pagina actual para marcar el menu lateral activo.
        $rol = $this->session->userdata('rol');
        $controlador = $this->uri->segment(1) ?: 'dashboard';
        $metodo = $this->uri->segment(2) ?: 'index';
        $activo = function ($items) use ($controlador) {
            return in_array($controlador, (array) $items, TRUE) ? 'active' : '';
        };
        $mostrarInventario = in_array($controlador, ['productos', 'proveedores'], TRUE);
        $mostrarVentas = $controlador === 'ventas' || $controlador === 'caja';
    ?>
    <!-- Menu lateral principal: agrupa ventas, inventario y administracion. -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo site_url('dashboard'); ?>">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="sidebar-brand-text mx-3">StockFlow</div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item <?= $activo('dashboard'); ?>">
            <a class="nav-link" href="<?php echo site_url('dashboard'); ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span><?= $rol == 'Super Admin' ? 'Panel global' : 'Panel Principal'; ?></span>
            </a>
        </li>

        <?php if ($rol == 'Super Admin'): ?>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Sistema</div>

            <li class="nav-item <?= $activo('superadmin'); ?>">
                <a class="nav-link" href="<?php echo site_url('superadmin/empresas'); ?>">
                    <i class="fas fa-store"></i>
                    <span>Ferreterias</span>
                </a>
            </li>

            <li class="nav-item <?= $activo('perfil'); ?>">
                <a class="nav-link" href="<?php echo site_url('perfil'); ?>">
                    <i class="fas fa-user"></i>
                    <span>Mi perfil</span>
                </a>
            </li>
        <?php else: ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Operaciones</div>

        <li class="nav-item <?= $activo(['ventas', 'caja']); ?>">
            <a class="nav-link <?= $mostrarVentas ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#menuVentas" aria-expanded="<?= $mostrarVentas ? 'true' : 'false'; ?>" aria-controls="menuVentas">
                <i class="fas fa-shopping-cart"></i>
                <span>Ventas y caja</span>
            </a>
            <div id="menuVentas" class="collapse <?= $mostrarVentas ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= $controlador === 'ventas' && $metodo === 'index' ? 'active' : ''; ?>" href="<?php echo site_url('ventas'); ?>">Nueva venta</a>
                    <a class="collapse-item <?= $controlador === 'ventas' && $metodo === 'historial' ? 'active' : ''; ?>" href="<?php echo site_url('ventas/historial'); ?>">Historial</a>
                    <a class="collapse-item <?= $controlador === 'caja' ? 'active' : ''; ?>" href="<?php echo site_url('caja'); ?>">Caja diaria</a>
                </div>
            </div>
        </li>

        <li class="nav-item <?= $activo(['productos', 'proveedores']); ?>">
            <a class="nav-link <?= $mostrarInventario ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#menuInventario" aria-expanded="<?= $mostrarInventario ? 'true' : 'false'; ?>" aria-controls="menuInventario">
                <i class="fas fa-boxes"></i>
                <span>Inventario</span>
            </a>
            <div id="menuInventario" class="collapse <?= $mostrarInventario ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= $controlador === 'productos' ? 'active' : ''; ?>" href="<?php echo site_url('productos'); ?>">Productos</a>
                    <?php if ($rol == 'Administrador'): ?>
                        <a class="collapse-item <?= $controlador === 'proveedores' ? 'active' : ''; ?>" href="<?php echo site_url('proveedores'); ?>">Proveedores</a>
                    <?php endif; ?>
                </div>
            </div>
        </li>

        <?php if ($rol == 'Administrador'): ?>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Administracion</div>

            <li class="nav-item <?= $activo('clientes'); ?>">
                <a class="nav-link" href="<?php echo site_url('clientes'); ?>">
                    <i class="fas fa-users"></i>
                    <span>Clientes</span>
                </a>
            </li>

            <li class="nav-item <?= $activo('empleados'); ?>">
                <a class="nav-link" href="<?php echo site_url('empleados'); ?>">
                    <i class="fas fa-id-badge"></i>
                    <span>Empleados</span>
                </a>
            </li>

            <li class="nav-item <?= $activo('reportes'); ?>">
                <a class="nav-link" href="<?php echo site_url('reportes'); ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reportes</span>
                </a>
            </li>
        <?php endif; ?>

        <li class="nav-item <?= $activo('perfil'); ?>">
            <a class="nav-link" href="<?php echo site_url('perfil'); ?>">
                <i class="fas fa-user"></i>
                <span>Mi perfil</span>
            </a>
        </li>
        <?php endif; ?>

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>
<?php endif; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<!-- Barra superior con regreso al panel, datos de empresa y cierre de sesion. -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="mr-auto">
        <a href="<?php echo site_url('dashboard'); ?>" class="btn btn-outline-primary btn-sm mb-2" aria-label="Volver al panel principal">
            <i class="fas fa-arrow-left"></i> Volver al panel
        </a>
    </div>

    <div class="d-none d-md-block mr-3">
        <?php $this->load->view('template/empresa_badge'); ?>
    </div>

    <div class="mr-3">
        <?php $this->load->view('template/usuario_badge'); ?>
    </div>

    <a href="<?php echo site_url('login/salir'); ?>" class="btn btn-danger btn-sm" data-confirm="Seguro que deseas cerrar sesion?">
        <i class="fas fa-sign-out-alt"></i> Cerrar sesion
    </a>
</nav>

<?php if ($this->session->flashdata('mensaje')): ?>
    <div class="container-fluid">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= html_escape($this->session->flashdata('mensaje')); ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="container-fluid">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= html_escape($this->session->flashdata('error')); ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    </div>
<?php endif; ?>
