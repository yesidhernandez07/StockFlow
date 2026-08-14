<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?= (int) $venta->id_venta; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; }
        .acciones-ticket {
            display: flex;
            gap: 8px;
            padding: 10px;
        }
        .accion-ticket {
            background: #4e73df;
            border: 0;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            display: inline-block;
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 8px 10px;
            text-decoration: none;
        }
        .accion-ticket.secundaria { background: #858796; }
        .accion-ticket.exito { background: #1cc88a; }
        .ticket { width: 280px; padding: 12px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #333; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .right { text-align: right; }
        @media print { .acciones-ticket { display: none; } }
    </style>
</head>
<body>
    <!-- Ticket imprimible de venta para entregar al cliente. -->
    <div class="acciones-ticket">
        <a class="accion-ticket secundaria" href="<?= site_url('ventas'); ?>">Volver a ventas</a>
        <a class="accion-ticket secundaria" href="<?= site_url('ventas/historial'); ?>">Historial</a>
        <button class="accion-ticket exito" onclick="window.print()">Imprimir</button>
    </div>

    <div class="ticket">
        <div class="center">
            <strong><?= html_escape($empresa ? $empresa->nombre : 'StockFlow'); ?></strong><br>
            <?= $empresa && !empty($empresa->nit) ? 'NIT: ' . html_escape($empresa->nit) . '<br>' : ''; ?>
            <?= $empresa && !empty($empresa->direccion) ? html_escape($empresa->direccion) . '<br>' : ''; ?>
            <?= $empresa && !empty($empresa->telefono) ? 'Tel: ' . html_escape($empresa->telefono) . '<br>' : ''; ?>
        </div>

        <div class="line"></div>
        Venta #<?= (int) $venta->id_venta; ?><br>
        Fecha: <?= html_escape($venta->fecha); ?><br>
        <?php
            $documento_cliente = isset($venta->documento) ? trim($venta->documento) : '';
            $es_consumidor_final = $documento_cliente === '' || strtoupper($documento_cliente) === 'GENERAL';
        ?>
        Cliente: <?= $es_consumidor_final ? 'Consumidor final' : html_escape($venta->cliente); ?><br>
        <?php if (!$es_consumidor_final): ?>
            CC/Documento: <?= html_escape($documento_cliente); ?><br>
        <?php endif; ?>
        Cajero: <?= html_escape($venta->usuario); ?><br>
        Pago: <?= html_escape($venta->metodo_pago); ?>
        <div class="line"></div>

        <!-- Detalle de productos vendidos. -->
        <table>
            <?php foreach ($detalles as $d): ?>
            <tr>
                <td colspan="2"><?= html_escape($d->producto); ?></td>
            </tr>
            <tr>
                <td><?= (int) $d->cantidad; ?> x $<?= number_format((float) $d->precio, 2); ?></td>
                <td class="right">$<?= number_format((float) $d->subtotal, 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="line"></div>
        <table>
            <tr>
                <td><strong>Total</strong></td>
                <td class="right"><strong>$<?= number_format((float) $venta->total, 2); ?></strong></td>
            </tr>
        </table>
        <div class="line"></div>
        <div class="center">Gracias por su compra</div>
    </div>
    <?php $this->load->view('template/url_oculta', ['guardar_ruta' => FALSE]); ?>
</body>
</html>
