<?php $this->load->view('template/header'); ?>

<!-- Historial de ventas de la empresa actual con acciones por venta. -->
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Historial de ventas</h1>
        <a href="<?= site_url('ventas'); ?>" class="btn btn-primary">
            <i class="fas fa-cash-register"></i> Nueva venta
        </a>
    </div>

    <!-- Tabla de ventas: permite ver detalle, imprimir ticket o anular. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="example1">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Cajero</th>
                    <th>Metodo</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $v): ?>
                <tr>
                    <td><?= (int) $v->id_venta; ?></td>
                    <td><?= html_escape($v->fecha); ?></td>
                    <td><?= html_escape($v->cliente); ?></td>
                    <td><?= html_escape($v->usuario); ?></td>
                    <td><?= html_escape($v->metodo_pago); ?></td>
                    <td>$<?= number_format((float) $v->total, 2); ?></td>
                    <td>
                        <?php if ((int) $v->estado === 1): ?>
                            <span class="badge badge-success">Activa</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Anulada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn btn-info btn-sm" href="<?= site_url('ventas/detalle/' . $v->id_venta); ?>" title="Ver detalle de la venta">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a class="btn btn-secondary btn-sm" href="<?= site_url('ventas/ticket/' . $v->id_venta); ?>" target="_blank" title="Abrir ticket para imprimir">
                            <i class="fas fa-receipt"></i>
                        </a>
                        <?php if ((int) $v->estado === 1): ?>
                            <a class="btn btn-danger btn-sm" href="<?= site_url('ventas/anular/' . $v->id_venta); ?>" data-confirm="Anular venta y devolver stock?" title="Anular venta y devolver stock">
                                <i class="fas fa-ban"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>
