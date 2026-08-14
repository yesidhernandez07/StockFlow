<?php $this->load->view('template/header'); ?>

<!-- Detalle de una venta especifica y sus productos vendidos. -->
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Detalle de venta #<?= (int) $venta->id_venta; ?></h1>
        <a href="<?= site_url('ventas/ticket/' . $venta->id_venta); ?>" target="_blank" class="btn btn-secondary" title="Abrir ticket para imprimir">
            <i class="fas fa-print"></i> Imprimir
        </a>
    </div>

    <!-- Datos generales de la venta. -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3"><strong>Fecha:</strong> <?= html_escape($venta->fecha); ?></div>
                <div class="col-md-3"><strong>Cliente:</strong> <?= html_escape($venta->cliente); ?></div>
                <div class="col-md-3"><strong>Cajero:</strong> <?= html_escape($venta->usuario); ?></div>
                <div class="col-md-3"><strong>Metodo:</strong> <?= html_escape($venta->metodo_pago); ?></div>
            </div>
        </div>
    </div>

    <!-- Detalle producto por producto de la venta. -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="example1">
            <thead class="thead-dark">
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalles as $d): ?>
                <tr>
                    <td><?= html_escape($d->producto); ?></td>
                    <td><?= (int) $d->cantidad; ?></td>
                    <td>$<?= number_format((float) $d->precio, 2); ?></td>
                    <td>$<?= number_format((float) $d->subtotal, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">Total</th>
                    <th>$<?= number_format((float) $venta->total, 2); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>
