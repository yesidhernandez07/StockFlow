<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>StockFlow - Panel principal</title>

    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
</head>

<body id="page-top">
<!-- Panel principal del administrador de ferreteria. -->
<div id="wrapper">
    <!-- Menu lateral con modulos completos para el administrador. -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo site_url('dashboard'); ?>">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="sidebar-brand-text mx-3">StockFlow</div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item active">
            <a class="nav-link" href="<?php echo site_url('dashboard'); ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Panel Principal</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Modulos</div>

        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('reportes'); ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Reportes</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('caja'); ?>">
                <i class="fas fa-cash-register"></i>
                <span>Caja</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('productos'); ?>">
                <i class="fas fa-box"></i>
                <span>Productos</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('ventas'); ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Ventas</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('ventas/historial'); ?>">
                <i class="fas fa-history"></i>
                <span>Historial ventas</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('clientes'); ?>">
                <i class="fas fa-fw fa-users"></i>
                <span>Clientes</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('proveedores'); ?>">
                <i class="fas fa-truck"></i>
                <span>Proveedores</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('perfil'); ?>">
                <i class="fas fa-user"></i>
                <span>Mi perfil</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('empleados'); ?>">
                <i class="fas fa-id-badge"></i>
                <span>Empleados</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <!-- Barra superior con empresa, usuario y salida. -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <div class="mr-auto ml-md-3 my-2 my-md-0">
                    <?php $this->load->view('template/empresa_badge'); ?>
                </div>

                <ul class="navbar-nav ml-auto">
                    <div class="topbar-divider d-none d-sm-block"></div>
                    <li class="nav-item no-arrow">
                        <?php $this->load->view('template/usuario_badge'); ?>
                    </li>
                    <li class="nav-item ml-3">
                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#logoutModal">
                            <i class="fas fa-sign-out-alt"></i> Cerrar sesion
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-3 mb-sm-0 text-gray-800">Panel Principal</h1>
                    <div>
                        <a href="<?php echo site_url('ventas'); ?>" class="btn btn-primary btn-sm shadow-sm">
                            <i class="fas fa-shopping-cart fa-sm text-white-50"></i> Nueva venta
                        </a>
                        <a href="<?php echo site_url('caja'); ?>" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-cash-register fa-sm text-white-50"></i> Ver caja
                        </a>
                    </div>
                </div>

                <!-- Tarjetas de indicadores rapidos de la empresa. -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventas de hoy</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($ventas_hoy, 2); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Productos</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo (int) $total_productos; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Stock bajo</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo (int) $stock_bajo_count; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Clientes</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo (int) $total_clientes; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Accesos rapidos</h6>
                            </div>
                            <div class="card-body">
                                <a href="<?php echo site_url('productos'); ?>" class="btn btn-outline-primary mb-2 mr-2">
                                    <i class="fas fa-box"></i> Gestionar productos
                                </a>
                                <a href="<?php echo site_url('clientes'); ?>" class="btn btn-outline-info mb-2 mr-2">
                                    <i class="fas fa-users"></i> Clientes
                                </a>
                                <a href="<?php echo site_url('reportes'); ?>" class="btn btn-outline-danger mb-2 mr-2">
                                    <i class="fas fa-chart-bar"></i> Reportes
                                </a>
                                <a href="<?php echo site_url('ventas/historial'); ?>" class="btn btn-outline-secondary mb-2">
                                    <i class="fas fa-history"></i> Historial ventas
                                </a>
                                <a href="<?php echo site_url('empleados'); ?>" class="btn btn-outline-success mb-2">
                                    <i class="fas fa-id-badge"></i> Empleados
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="card shadow h-100 <?php echo $caja_abierta ? 'border-left-success' : 'border-left-warning'; ?>">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-uppercase mb-1 <?php echo $caja_abierta ? 'text-success' : 'text-warning'; ?>">
                                    Estado de caja
                                </div>
                                <div class="h5 mb-2 font-weight-bold text-gray-800">
                                    <?php echo $caja_abierta ? 'Caja abierta' : 'Caja cerrada'; ?>
                                </div>
                                <p class="text-muted mb-3">Ventas del mes: $<?php echo number_format($ventas_mes, 2); ?></p>
                                <a href="<?php echo site_url('caja'); ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-cash-register"></i> Administrar caja
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla corta para revisar inventario agregado recientemente. -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Inventario reciente</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Codigo</th>
                                        <th>Producto</th>
                                        <th>Categoria</th>
                                        <th>Stock</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($productos_recientes)): ?>
                                        <?php foreach ($productos_recientes as $producto): ?>
                                            <tr>
                                                <td>#<?php echo (int) $producto->id_producto; ?></td>
                                                <td><?php echo html_escape($producto->nombre); ?></td>
                                                <td><?php echo html_escape($producto->categoria ?: 'Sin categoria'); ?></td>
                                                <td><?php echo (int) $producto->stock; ?> <?php echo html_escape($producto->unidad_medida ?: 'unidades'); ?></td>
                                                <td>
                                                    <?php if ((int) $producto->stock <= (int) $producto->stock_minimo): ?>
                                                        <span class="badge badge-danger">Stock bajo</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-success">Disponible</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Aun no hay productos registrados.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; StockFlow <?php echo date('Y'); ?></span>
                </div>
            </div>
        </footer>
    </div>
</div>

<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Cerrar sesion</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">Seguro que deseas cerrar sesion?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <a href="<?php echo site_url('login/salir'); ?>" class="btn btn-danger">Cerrar sesion</a>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/sb-admin-2.min.js'); ?>"></script>
<?php $this->load->view('template/url_oculta'); ?>
</body>
</html>
