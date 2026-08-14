<?php
$CI =& get_instance();
$empresa_nombre = $CI->session->userdata('empresa_nombre');
$empresa_nit = $CI->session->userdata('empresa_nit');
$empresa_logo = $CI->session->userdata('empresa_logo');
$es_super_admin = $CI->session->userdata('rol') === 'Super Admin';

if ($es_super_admin) {
    $empresa_nombre = 'StockFlow';
    $empresa_nit = 'Control multiempresa';
    $empresa_logo = '';
} elseif ($CI->session->userdata('id_empresa')) {
    $empresa = $CI->db
        ->where('id_empresa', $CI->session->userdata('id_empresa'))
        ->get('empresa')
        ->row();

    if ($empresa) {
        $empresa_nombre = $empresa->nombre;
        $empresa_nit = $empresa->nit;
        $empresa_logo = $empresa->logo;
        $CI->session->set_userdata([
            'empresa_nombre' => $empresa_nombre,
            'empresa_nit' => $empresa_nit,
            'empresa_logo' => $empresa_logo
        ]);
    }
}

$logo_url = '';

if ($empresa_logo) {
    $opciones = [
        $empresa_logo,
        'uploads/' . $empresa_logo,
        'uploads/empresas/' . $empresa_logo
    ];

    foreach ($opciones as $ruta) {
        if (is_file(FCPATH . $ruta)) {
            $logo_url = base_url($ruta);
            break;
        }
    }
}
?>

<div class="d-flex align-items-center">
    <?php if ($logo_url): ?>
        <img src="<?= $logo_url; ?>" alt="<?= html_escape($empresa_nombre); ?>" class="rounded border mr-2" style="width: 42px; height: 42px; object-fit: cover;">
    <?php else: ?>
        <div class="rounded border bg-light d-flex align-items-center justify-content-center mr-2" style="width: 42px; height: 42px;">
            <i class="fas fa-store text-primary"></i>
        </div>
    <?php endif; ?>

    <div>
        <div class="font-weight-bold text-gray-900">
            <?= html_escape($empresa_nombre ?: 'StockFlow'); ?>
        </div>
        <?php if ($empresa_nit): ?>
            <div class="small text-muted"><?= $es_super_admin ? html_escape($empresa_nit) : 'NIT: ' . html_escape($empresa_nit); ?></div>
        <?php endif; ?>
    </div>
</div>
