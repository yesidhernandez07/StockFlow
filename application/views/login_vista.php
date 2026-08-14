<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockFlow - Iniciar sesion</title>
    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">

    
</head>
<body class="bg-gradient-primary">

<!-- Pantalla de inicio de sesion para todos los roles. -->
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-start pt-5">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-flex bg-primary text-white align-items-center justify-content-center">
                            <div class="text-center px-5">
                                <i class="fas fa-store fa-4x mb-4"></i>
                                <h2 class="h3 font-weight-bold">StockFlow</h2>
                                <p class="mb-0">Ventas, inventario, caja y reportes para ferreterias multiempresa.</p>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <!-- Formulario de acceso con usuario y contrasena. -->
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-2">Bienvenido</h1>
                                    <p class="text-muted mb-4">Ingresa con tu usuario asignado</p>
                                </div>

                                <?php if (isset($error_msg)): ?>
                                    <div class="alert alert-danger">
                                        <strong>Atencion:</strong> <?= html_escape($error_msg); ?>
                                    </div>
                                <?php endif; ?>

                                <form class="user" action="<?php echo site_url('login/ingresar'); ?>" method="POST">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user" name="usuario" placeholder="Usuario" required autofocus>
                                    </div>

                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user" name="contrasena" placeholder="Contrasena" required>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        <i class="fas fa-sign-in-alt mr-1"></i> Ingresar
                                    </button>
                                </form>

                                <hr>

                                <div class="text-center">
                                    <a class="small" href="<?php echo base_url(); ?>">
                                        <i class="fas fa-arrow-left"></i> Volver a la pagina principal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/sb-admin-2.min.js'); ?>"></script>

<?php $this->load->view('template/url_oculta'); ?>


</html>
