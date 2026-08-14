<?php $this->load->view('template/header'); ?>
<?php
// Formatea fechas de caja con hora local y AM/PM para que sean faciles de leer.
$formato_fecha_caja = function ($fecha) {
    // Muestra la hora local de Colombia en formato claro con AM/PM.
    if (empty($fecha) || $fecha === '0000-00-00 00:00:00') {
        return 'Sin cierre';
    }

    return date('d/m/Y h:i A', strtotime($fecha));
};
?>

<!-- Vista de caja diaria: apertura, cierre e historial de movimientos. -->
<div class="container-fluid mt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-3 mb-sm-0 text-gray-800">Caja diaria</h1>
        <div>
            <a href="<?= site_url('dashboard'); ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-home"></i> Panel principal
            </a>
            <a href="<?= site_url('ventas'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-shopping-cart"></i> Ir a ventas
            </a>
        </div>
    </div>

    <?php if ($caja_abierta): ?>
        <!-- Cuando hay caja abierta, se muestra el formulario para cerrarla. -->
        <div class="card shadow mb-4 border-left-success">
            <div class="card-body">
                <h5 class="text-success">Caja abierta</h5>
                <p class="mb-1">Apertura: <?= html_escape($formato_fecha_caja($caja_abierta->fecha_apertura)); ?></p>
                <p class="mb-1">Usuario: <?= html_escape($caja_abierta->usuario); ?></p>
                <p class="mb-3">Ventas acumuladas: $<?= number_format((float) $caja_abierta->total_ventas, 2); ?></p>

                <form method="POST" action="<?= site_url('caja/cerrar/' . $caja_abierta->id_caja); ?>" data-confirm="Cerrar caja?">
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-4 mb-md-0">
                            <label>Monto final</label>
                            <input type="number" name="monto_final" class="form-control" min="0" step="0.01" placeholder="Ej: 150000" required>
                        </div>
                        <div class="form-group col-md-3 mb-md-0">
                            <button class="btn btn-danger btn-block" title="Cerrar caja del dia">
                                <i class="fas fa-lock"></i> Cerrar caja
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Si no hay caja abierta, se solicita el monto inicial para comenzar ventas. -->
        <div class="card shadow mb-4 border-left-warning">
            <div class="card-body">
                <h5>Abrir caja</h5>
                <p class="text-muted mb-3">
                    La apertura queda registrada con el usuario que inicio sesion:
                    <strong><?= html_escape($this->session->userdata('nombre')); ?></strong>.
                </p>
                <form method="POST" action="<?= site_url('caja/abrir'); ?>" data-confirm="Abrir caja con este monto inicial?">
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-4 mb-md-0">
                            <label>Monto inicial <span class="text-muted">(opcional)</span></label>
                            <input type="number" name="monto_inicial" class="form-control" min="0" step="0.01" placeholder="Si queda vacio se toma como 0" autofocus>
                        </div>
                        <div class="form-group col-md-3 mb-md-0">
                            <button class="btn btn-success btn-block" title="Abrir caja para permitir ventas">
                                <i class="fas fa-lock-open"></i> Abrir caja
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Historial de cajas de la empresa actual. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="example1">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Apertura</th>
                    <th>Inicial</th>
                    <th>Cierre</th>
                    <th>Final</th>
                    <th>Ventas</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cajas as $c): ?>
                <tr>
                    <td><?= (int) $c->id_caja; ?></td>
                    <td><?= html_escape($c->usuario); ?></td>
                    <td><?= html_escape($formato_fecha_caja($c->fecha_apertura)); ?></td>
                    <td>$<?= number_format((float) $c->monto_inicial, 2); ?></td>
                    <td><?= html_escape($formato_fecha_caja($c->fecha_cierre)); ?></td>
                    <td>$<?= number_format((float) $c->monto_final, 2); ?></td>
                    <td>$<?= number_format((float) $c->total_ventas, 2); ?></td>
                    <td><?= (int) $c->estado === 1 ? '<span class="badge badge-success">Abierta</span>' : '<span class="badge badge-secondary">Cerrada</span>'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>
