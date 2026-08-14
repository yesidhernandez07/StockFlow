<?php
$CI =& get_instance();
$nombre_usuario = $CI->session->userdata('nombre') ?: 'Usuario';
$rol_usuario = $CI->session->userdata('rol') ?: '';
$foto_perfil = $CI->session->userdata('foto_perfil');
$foto_url = '';

// Resuelve la foto del usuario activo para reutilizarla en todas las barras superiores.
if ($foto_perfil && is_file(FCPATH . $foto_perfil)) {
    $foto_url = base_url($foto_perfil);
}
?>

<div class="d-flex align-items-center">
    <span class="mr-2 d-none d-lg-inline text-gray-600 small">
        <strong><?= html_escape($nombre_usuario); ?></strong>
        <?php if ($rol_usuario): ?>
            (<span class="text-primary"><?= html_escape($rol_usuario); ?></span>)
        <?php endif; ?>
    </span>

    <?php if ($foto_url): ?>
        <img src="<?= $foto_url; ?>" alt="Foto de perfil" class="rounded-circle border" style="width: 34px; height: 34px; object-fit: cover;">
    <?php else: ?>
        <i class="fas fa-user-circle fa-2x text-gray-400"></i>
    <?php endif; ?>
</div>
