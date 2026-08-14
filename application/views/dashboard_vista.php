<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>StockFlow - Panel de Control</title>

    <!-- Fuentes y Iconos de la plantilla desde la carpeta vendor -->
    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Estilos oficiales de SB Admin 2 que se ven en tus archivos -->
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
</head>

<body id="page-top">
    <!-- Panel antiguo de respaldo; los roles actuales usan dashboards especificos. -->

    <!-- Contenedor de la Página -->
    <div id="wrapper">

        <!-- MENÚ LATERAL (SIDEBAR) -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Logo y Nombre del Proyecto -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="sidebar-brand-text mx-3">StockFlow</div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- Ítem: Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="<?php echo site_url('dashboard'); ?>"
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Panel Principal</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Módulos Globales</div>

            <!-- Ítem: Productos -->
            
<li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('productos'); ?>">
        <i class="fas fa-fw fa-box"></i>
        <span>Productos</span>
    </a>
</li>


            <!-- Ítem: Ventas -->
           
<li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('ventas'); ?>">
        <i class="fas fa-shopping-cart"></i>
        <span>Ventas</span>
    </a>
</li>


            <!-- Ítem: Clientes -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo site_url('clientes'); ?>"
                    <i class="fas fa-fw fa-users"></i>
                    <span>Clientes</span>
                </a>
            </li>


            <hr class="sidebar-divider d-none d-md-block">

            <!-- Botón para encoger menú -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <!-- CONTENIDO principal -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- BARRA SUPERIOR (TOPBAR) -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Info de la Empresa del Usuario Activo -->
                    <div class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100">
                        <span class="text-gray-800 font-weight-bold">
                            <i class="fas fa-building mr-1 text-primary"></i> 
                            Sede de Operaciones ID: #<?php echo $this->session->userdata('id_empresa'); ?>
                        </span>
                    </div>

                    <!-- Datos del Usuario en Sesión -->
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <strong><?php echo $this->session->userdata('nombre'); ?></strong> 
                                    (<span class="text-primary"><?php echo $this->session->userdata('rol'); ?></span>)
                                </span>
                                <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- CONTENIDO DE LA PÁGINA -->
                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Panel de Control General</h1>
                    </div>

                    <!-- FILA DE TARJETAS MÉTRICAS (Estilo SB Admin 2) -->
                    <div class="row">

                        <!-- Ventas Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventas (Mensual)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">$0.00</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Productos Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Productos en Sistema</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alertas Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Alertas de Stock Mínimo</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Clientes Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Clientes Registrados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TABLA CENTRAL DE SUSTENTACIÓN -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Monitoreo de Inventario Reciente</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Producto</th>
                                            <th>Categoría</th>
                                            <th>Stock</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#0001</td>
                                            <td>Muestra Base Sistema</td>
                                            <td>Herramientas</td>
                                            <td>0 Unidades</td>
                                            <td><span class="badge badge-secondary">Sin Datos</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Botón Formal de Salida -->
                    <div class="mb-4">
                        <a href="<?php echo site_url('login'); ?>" class="btn btn-danger btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-sign-out-alt"></i>
                            </span>
                            <span class="text">Cerrar Sesión del Sistema</span>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Footer Corporativo -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; StockFlow <?php echo date('Y'); ?></span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- CARGA DE ARCHIVOS JAVASCRIPT (Siguiendo el mapa exacto de tu carpeta vendor y js) -->
  <!-- Carga de JS desde la carpeta assets -->
<link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">

<script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>

<?php $this->load->view('template/url_oculta'); ?>
</body>
</html>
