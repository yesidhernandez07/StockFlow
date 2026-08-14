<?php $this->load->view('template/header'); ?>

<!-- Reportes operativos de ventas, inventario bajo y productos mas vendidos. -->
<div class="container-fluid mt-4">
    <h1 class="h3 mb-4 text-gray-800">Reportes</h1>

    <!-- Tarjetas de resumen rapido para el dia, el mes y alertas de stock. -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventas de hoy</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($ventas_hoy, 2); ?></div>
                    <div class="small text-muted"><?= (int) $cantidad_ventas_hoy; ?> ventas</div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Ventas del mes</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($ventas_mes, 2); ?></div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Productos con stock bajo</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($stock_bajo); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comparativos para revisar que dias o meses vendieron mas. -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ventas por dia</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Dia</th>
                                    <th>Ventas</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ventas_por_dia as $fila): ?>
                                <tr>
                                    <td><?= html_escape($fila->periodo); ?></td>
                                    <td><?= (int) $fila->cantidad; ?></td>
                                    <td>$<?= number_format((float) $fila->total, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Ventas por mes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Mes</th>
                                    <th>Ventas</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ventas_por_mes as $fila): ?>
                                <tr>
                                    <td><?= html_escape($fila->periodo); ?></td>
                                    <td><?= (int) $fila->cantidad; ?></td>
                                    <td>$<?= number_format((float) $fila->total, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ranking de productos con mejor salida. -->
    <h5 class="mb-3">Productos mas vendidos</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-striped datatable">
            <thead class="thead-dark">
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos_mas_vendidos as $p): ?>
                <tr>
                    <td><?= html_escape($p->nombre); ?></td>
                    <td><?= (int) $p->cantidad; ?></td>
                    <td>$<?= number_format((float) $p->total, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Productos que necesitan reposicion segun el minimo configurado. -->
    <h5 class="mb-3">Stock bajo</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable">
            <thead class="thead-dark">
                <tr>
                    <th>Producto</th>
                    <th>Categoria</th>
                    <th>Stock</th>
                    <th>Minimo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stock_bajo as $p): ?>
                <tr>
                    <td><?= html_escape($p->nombre); ?></td>
                    <td><?= html_escape($p->categoria); ?></td>
                    <td><span class="badge badge-danger"><?= (int) $p->stock; ?> <?= html_escape($p->unidad_medida ?: 'unidades'); ?></span></td>
                    <td><?= (int) $p->stock_minimo; ?> <?= html_escape($p->unidad_medida ?: 'unidades'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('template/footer'); ?>
