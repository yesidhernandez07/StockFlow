<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>StockFlow - Cajero</title>

    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
</head>

<body id="page-top">

<!-- Panel principal del cajero, enfocado en ventas y caja. -->
<div id="wrapper">

    <!-- Menu lateral reducido para operaciones de mostrador. -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">
        <a class="sidebar-brand d-flex align-items-center justify-content-center">
            <div class="sidebar-brand-icon">
                <i class="fas fa-cash-register"></i>
            </div>
            <div class="sidebar-brand-text mx-3">Caja</div>
        </a>

        <hr class="sidebar-divider">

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
            <a class="nav-link" href="<?php echo site_url('caja'); ?>">
                <i class="fas fa-cash-register"></i>
                <span>Caja</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('productos'); ?>">
                <i class="fas fa-box"></i>
                <span>Consultar productos</span>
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
            <!-- Barra superior con empresa, usuario y cierre de sesion. -->
            <nav class="navbar navbar-light bg-white shadow mb-4 d-flex justify-content-between">
                <?php $this->load->view('template/empresa_badge'); ?>
                <div class="d-flex align-items-center">
                    <div class="ml-3 mr-3">
                        <?php $this->load->view('template/usuario_badge'); ?>
                    </div>
                    <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#logoutModal">
                        <i class="fas fa-sign-out-alt"></i> Cerrar sesion
                    </a>
                </div>
            </nav>

            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-3 mb-sm-0 text-gray-800">Punto de Venta</h1>
                    <a href="<?php echo site_url('ventas'); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-shopping-cart"></i> Nueva venta
                    </a>
                </div>

                <!-- Indicadores principales para el cajero. -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventas de hoy</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($ventas_hoy, 2); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Caja</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $caja_abierta ? 'Abierta' : 'Cerrada'; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Productos</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo (int) $total_productos; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        <h5>Acciones rapidas</h5>
                        <p class="text-muted">Usa estos accesos para trabajar mas rapido en mostrador.</p>
                        <a href="<?php echo site_url('ventas'); ?>" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i> Ir a ventas
                        </a>
                        <a href="<?php echo site_url('caja'); ?>" class="btn btn-success">
                            <i class="fas fa-cash-register"></i> Caja diaria
                        </a>
                        <a href="<?php echo site_url('productos'); ?>" class="btn btn-info">
                            <i class="fas fa-search"></i> Consultar productos
                        </a>
                    </div>
                </div>

            </div>
        </div>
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
<script>
// Vuelve al panel evitando quedar atrapado en la misma URL.
function stockflowVolver() {
    var anterior = document.referrer || "";
    if (anterior && anterior.indexOf(window.location.origin) === 0 && anterior.indexOf('/ingresar') === -1) {
        var urlAnterior = new URL(anterior);
        if (urlAnterior.pathname === window.location.pathname && urlAnterior.search === window.location.search) {
            window.location.href = "<?php echo site_url('dashboard'); ?>";
            return;
        }
        window.location.href = anterior;
        return;
    }
    window.location.href = "<?php echo site_url('dashboard'); ?>";
}
</script>

<?php $this->load->view('template/url_oculta'); ?>

</body>
</html>
