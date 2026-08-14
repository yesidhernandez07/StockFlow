<?php $this->load->view('template/header'); ?>

<?php
// Resuelve la foto de perfil actual para mostrarla en la tarjeta.
$foto = '';
if (!empty($usuario->foto_perfil) && is_file(FCPATH . $usuario->foto_perfil)) {
    $foto = base_url($usuario->foto_perfil);
}

$logo_empresa = '';
// Resuelve el logo de empresa cuando el usuario es administrador.
if (!empty($empresa->logo) && is_file(FCPATH . $empresa->logo)) {
    $logo_empresa = base_url($empresa->logo);
}
?>

<div class="container-fluid mt-4">
    <h1 class="h3 mb-4 text-gray-800">Mi perfil</h1>

    <!-- Mensajes de resultado al actualizar la foto. -->
    <?php if ($this->session->flashdata('mensaje')): ?>
        <div class="alert alert-success"><?= html_escape($this->session->flashdata('mensaje')); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')); ?></div>
    <?php endif; ?>

    <!-- Tarjeta con datos del usuario y formulario para subir foto. -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <?php if ($foto): ?>
                        <img src="<?= $foto; ?>" alt="Foto de perfil" class="rounded-circle border" style="width: 140px; height: 140px; object-fit: cover;">
                    <?php else: ?>
                        <div class="rounded-circle border bg-light d-inline-flex align-items-center justify-content-center" style="width: 140px; height: 140px;">
                            <i class="fas fa-user fa-4x text-gray-400"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-5">
                    <h5 class="font-weight-bold mb-1"><?= html_escape($usuario->nombre); ?></h5>
                    <p class="text-muted mb-1"><?= html_escape($usuario->usuario); ?></p>
                    <p class="mb-0"><span class="badge badge-primary"><?= html_escape($usuario->rol); ?></span></p>
                </div>

                <div class="col-md-4">
                    <form action="<?= site_url('perfil/actualizar_foto'); ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Foto de perfil</label>
                            <input type="file" name="foto" class="form-control-file" accept="image/jpeg,image/png,image/webp" required>
                            <small class="form-text text-muted">Opcional. JPG, PNG o WEBP hasta 2 MB.</small>
                        </div>
                        <button class="btn btn-primary">
                            <i class="fas fa-upload"></i> Guardar foto
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($this->session->userdata('rol') === 'Administrador' && $empresa): ?>
        <!-- Configuracion visual de la empresa que aparece en la barra superior. -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Logo de la ferreteria</h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <?php if ($logo_empresa): ?>
                            <img src="<?= $logo_empresa; ?>" alt="<?= html_escape($empresa->nombre); ?>" class="rounded border" style="width: 140px; height: 140px; object-fit: cover;">
                        <?php else: ?>
                            <div class="rounded border bg-light d-inline-flex align-items-center justify-content-center" style="width: 140px; height: 140px;">
                                <i class="fas fa-store fa-4x text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5">
                        <h5 class="font-weight-bold mb-1"><?= html_escape($empresa->nombre); ?></h5>
                        <p class="text-muted mb-0">Este logo se muestra arriba para todos los usuarios de esta ferreteria.</p>
                    </div>
                    <div class="col-md-4">
                        <form action="<?= site_url('perfil/actualizar_logo_empresa'); ?>" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Logo de la empresa</label>
                                <input type="file" name="logo" class="form-control-file" accept="image/jpeg,image/png,image/webp" required>
                                <small class="form-text text-muted">JPG, PNG o WEBP hasta 2 MB.</small>
                            </div>
                            <button class="btn btn-primary">
                                <i class="fas fa-upload"></i> Guardar logo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php $this->load->view('template/footer'); ?>
