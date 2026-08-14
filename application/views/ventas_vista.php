<?php $this->load->view('template/header'); ?>

<style>
.catalogo-productos {
    max-height: calc(100vh - 285px);
    min-height: 360px;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 8px;
}

.producto-card .card-body {
    padding: 0.85rem;
}

.producto-card img,
.producto-card .producto-sin-imagen {
    height: 86px;
}

.producto-card h5 {
    font-size: 0.95rem;
    min-height: 2.25rem;
}

.carrito-fijo {
    position: sticky;
    top: 20px;
    max-height: calc(100vh - 120px);
}

.carrito-cuerpo {
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 185px);
}

.carrito-items {
    flex: 1 1 auto;
    max-height: clamp(170px, 32vh, 300px);
    min-height: 130px;
    overflow-y: auto;
    margin-bottom: 0.75rem;
}

.carrito-items tbody tr {
    min-height: 42px;
}

.carrito-items td,
.carrito-items th {
    vertical-align: middle;
}

.carrito-acciones {
    border-top: 1px solid #e3e6f0;
    flex-shrink: 0;
    padding-top: 0.75rem;
    background: #fff;
}

@media (max-height: 760px) {
    .carrito-cuerpo {
        max-height: calc(100vh - 165px);
    }

    .carrito-items {
        max-height: clamp(120px, 24vh, 210px);
        min-height: 100px;
    }

    .carrito-cuerpo .alert {
        display: none;
    }

    .carrito-cuerpo .form-group {
        margin-bottom: 0.55rem;
    }
}
</style>

<!-- Punto de venta: seleccion de productos, carrito, cliente y pago. -->
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Punto de venta</h4>
        <div>
            <a href="<?= site_url('ventas/historial'); ?>" class="btn btn-info btn-sm">
                <i class="fas fa-history"></i> Historial
            </a>
            <a href="<?= site_url('caja'); ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-cash-register"></i> Caja
            </a>
        </div>
    </div>

    <?php if (empty($caja_abierta)): ?>
        <div class="alert alert-warning">
            Para registrar ventas primero debes abrir la caja del dia. Entra a caja, escribe el monto inicial y pulsa Abrir caja.
            <a href="<?= site_url('caja'); ?>" class="alert-link">Ir a abrir caja</a>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Columna izquierda: catalogo filtrable de productos. -->
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="mb-0">Productos</h4>
                <span class="badge badge-light border">
                    <span id="productosVisibles">0</span> disponibles
                </span>
            </div>

            <select id="filtroCategoria" class="form-control mb-3" onchange="filtrarProductos()">
                <option value="">Todas las categorias</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= strtolower(html_escape($c->nombre)); ?>">
                        <?= html_escape($c->nombre); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="text" id="buscador" class="form-control mb-3" placeholder="Buscar producto..." onkeyup="filtrarProductos()">

            <div class="catalogo-productos">
            <div class="row" id="catalogoProductos">
                <?php foreach ($productos as $p): ?>
                <div class="col-md-4 mb-3 producto"
                    data-nombre="<?= strtolower(html_escape($p->nombre)); ?>"
                    data-categoria="<?= strtolower(html_escape($p->categoria ?? '')); ?>">
                    <div class="card shadow h-100 text-center producto-card">
                        <div class="card-body">
                            <?php if (!empty($p->imagen)): ?>
                                <img src="<?= base_url($p->imagen); ?>" alt="<?= html_escape($p->nombre); ?>" class="img-fluid rounded mb-2" style="width: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div class="producto-sin-imagen bg-light border text-muted d-flex align-items-center justify-content-center mb-2">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                            <?php endif; ?>

                            <h5><?= html_escape($p->nombre); ?></h5>
                            <p class="text-muted mb-1">Stock: <?= (int) $p->stock; ?> <?= html_escape($p->unidad_medida ?: 'unidades'); ?></p>
                            <span class="badge badge-<?= (int) $p->stock <= (int) $p->stock_minimo ? 'danger' : ((int) $p->stock <= ((int) $p->stock_minimo + 3) ? 'warning' : 'success'); ?> mb-2">
                                <?= (int) $p->stock <= (int) $p->stock_minimo ? 'Stock bajo' : ((int) $p->stock <= ((int) $p->stock_minimo + 3) ? 'Por agotarse' : 'Disponible'); ?>
                            </span>
                            <div class="small text-muted mb-2">Se vende por: <?= html_escape($p->unidad_medida ?: 'Unidad'); ?></div>
                            <h6 class="text-primary">$<?= number_format((float) $p->precio_venta, 2); ?></h6>

                            <button class="btn btn-success btn-sm"
                                onclick="abrirModal(
                                    <?= (int) $p->id_producto; ?>,
                                    <?= html_escape(json_encode($p->nombre)); ?>,
                                    <?= (float) $p->precio_venta; ?>,
                                    <?= (int) $p->stock; ?>
                                )">
                                <i class="fas fa-plus"></i> Agregar
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div id="sinProductos" class="alert alert-light border text-center d-none">
                No hay productos que coincidan con la busqueda.
            </div>
            </div>
        </div>

        <!-- Columna derecha: carrito y datos finales de la venta. -->
        <div class="col-md-4">
            <div class="card shadow carrito-fijo">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-shopping-cart"></i> Carrito</span>
                    <button class="btn btn-sm btn-light" onclick="toggleCarrito()" title="Ocultar o mostrar carrito">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <div class="card-body carrito-cuerpo" id="contenidoCarrito">
                    <div>
                    <div class="alert alert-light border py-2 small">
                        Si el comprador no da datos, deja seleccionado <strong>Consumidor final</strong>.
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center">
                            <label>Cliente</label>
                            <button type="button" class="btn btn-link btn-sm p-0" data-toggle="modal" data-target="#modalClienteRapido">
                                Registrar datos
                            </button>
                        </div>
                        <select id="idCliente" class="form-control form-control-sm">
                            <option value="<?= (int) $consumidor_final_id; ?>" selected>Consumidor final (sin cedula)</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?= (int) $cliente->id_cliente; ?>">
                                    <?= html_escape($cliente->nombre); ?>
                                    <?= !empty($cliente->documento) ? ' - ' . html_escape($cliente->documento) : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Metodo de pago</label>
                        <select id="metodoPago" class="form-control form-control-sm">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Tarjeta">Tarjeta</option>
                        </select>
                    </div>
                    </div>

                    <div class="carrito-items">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cant</th>
                                    <th>$</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="carritoTabla"></tbody>
                        </table>
                    </div>

                    <div class="carrito-acciones">
                        <h5>Total: $<span id="total">0.00</span></h5>

                        <button class="btn btn-danger btn-sm btn-block mt-2" onclick="vaciarCarrito()">
                            <i class="fas fa-trash"></i> Vaciar
                        </button>

                        <button onclick="finalizarVenta()" class="btn btn-success btn-block mt-2" <?= empty($caja_abierta) ? 'disabled title="Abre la caja del dia antes de finalizar ventas"' : 'title="Registrar venta"'; ?>>
                            <i class="fas fa-check"></i> Finalizar venta
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para registrar un cliente sin salir de la venta. -->
<div class="modal fade" id="modalClienteRapido" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="formClienteRapido">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Registrar cliente rapido</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Cedula o documento</label>
                    <input type="text" name="documento" class="form-control">
                    <small class="form-text text-muted">Opcional. Si no lo entrega, dejalo vacio.</small>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-control">
                </div>
                <div class="form-group">
                    <label>Direccion</label>
                    <input type="text" name="direccion" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-info">Guardar y usar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para elegir cantidad antes de enviar un producto al carrito. -->
<div class="modal fade" id="modalProducto">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Agregar producto</h5>
                <button class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body text-center">
                <h5 id="nombreProducto"></h5>
                <input type="number" id="cantidad" class="form-control text-center mt-3" value="1" min="1">
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" onclick="confirmarAgregar()">Agregar</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirmacion visual despues de guardar la venta. -->
<div class="modal fade" id="modalVentaExitosa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Venta registrada</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                La factura se abrio en otra ventana para imprimir o entregar al cliente.
            </div>
            <div class="modal-footer">
                <button class="btn btn-success" data-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

<script>
let carrito = [];
let productoActual = {};

// Da formato de dinero a los totales que se muestran en pantalla.
function dinero(valor) {
    return Number(valor).toFixed(2);
}

// Abre el modal para elegir la cantidad del producto seleccionado.
function abrirModal(id, nombre, precio, stock) {
    productoActual = { id, nombre, precio, stock };
    document.getElementById("nombreProducto").textContent = nombre;
    document.getElementById("cantidad").value = 1;
    $("#modalProducto").modal("show");
}

// Agrega el producto al carrito y evita vender mas unidades que el stock disponible.
function confirmarAgregar() {
    let cantidad = parseInt(document.getElementById("cantidad").value, 10);
    if (!cantidad || cantidad <= 0) {
        alert("Cantidad invalida");
        return;
    }

    let existente = carrito.find(p => p.id == productoActual.id);
    let totalCantidad = cantidad + (existente ? existente.cantidad : 0);

    if (totalCantidad > productoActual.stock) {
        alert("No hay suficiente stock");
        return;
    }

    if (existente) {
        existente.cantidad += cantidad;
        existente.subtotal = existente.cantidad * existente.precio;
    } else {
        carrito.push({
            ...productoActual,
            cantidad,
            subtotal: cantidad * productoActual.precio
        });
    }

    $("#modalProducto").modal("hide");
    mostrarCarrito();
}

// Redibuja la tabla del carrito y recalcula el total de la venta.
function mostrarCarrito() {
    let tabla = document.getElementById("carritoTabla");
    let total = 0;
    tabla.innerHTML = "";

    carrito.forEach((p, i) => {
        tabla.innerHTML += `
            <tr>
                <td>${p.nombre}</td>
                <td>
                    <button type="button" class="btn btn-light btn-sm" onclick="cambiarCantidad(${i}, -1)">-</button>
                    ${p.cantidad}
                    <button type="button" class="btn btn-light btn-sm" onclick="cambiarCantidad(${i}, 1)">+</button>
                </td>
                <td>$${dinero(p.subtotal)}</td>
                <td>
                    <button type="button" class="btn btn-light btn-sm" onclick="eliminar(${i})">x</button>
                </td>
            </tr>`;
        total += p.subtotal;
    });

    document.getElementById("total").textContent = dinero(total);
}

// Sube o baja la cantidad de un producto desde el carrito.
function cambiarCantidad(index, cambio) {
    let producto = carrito[index];
    let nuevaCantidad = producto.cantidad + cambio;

    if (nuevaCantidad > producto.stock) {
        alert("Stock maximo");
        return;
    }

    if (nuevaCantidad <= 0) {
        carrito.splice(index, 1);
    } else {
        producto.cantidad = nuevaCantidad;
        producto.subtotal = producto.cantidad * producto.precio;
    }

    mostrarCarrito();
}

// Quita un producto completo del carrito.
function eliminar(index) {
    carrito.splice(index, 1);
    mostrarCarrito();
}

// Limpia todo el carrito despues de confirmar con el usuario.
function vaciarCarrito() {
    if (carrito.length === 0) {
        return;
    }

    stockflowConfirmar("Vaciar el carrito actual?", function () {
        carrito = [];
        mostrarCarrito();
    });
}

// Valida el carrito y pide confirmacion antes de enviar la venta.
async function finalizarVenta() {
    if (carrito.length == 0) {
        alert("Carrito vacio");
        return;
    }

    const total = carrito.reduce((suma, producto) => suma + producto.subtotal, 0);
    stockflowConfirmar("Finalizar esta venta por $" + dinero(total) + "?", function () {
        enviarVenta();
    });
}

// Envia la venta al controlador y abre el ticket/factura si todo sale bien.
async function enviarVenta() {
    try {
        const respuesta = await fetch("<?= site_url('ventas/guardar'); ?>", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({
                carrito: carrito,
                id_cliente: document.getElementById("idCliente").value,
                metodo_pago: document.getElementById("metodoPago").value
            })
        });

        const texto = await respuesta.text();
        let data = {};

        try {
            data = JSON.parse(texto);
        } catch (e) {
            throw new Error("Respuesta invalida del servidor");
        }

        if (!respuesta.ok || data.status !== "ok") {
            throw new Error(data.message || "No se pudo registrar la venta");
        }

        $('#modalVentaExitosa').one('hidden.bs.modal', function () {
            location.reload();
        }).modal('show');
        if (data.ticket_url) {
            window.open(data.ticket_url, "_blank");
        }
        carrito = [];
        mostrarCarrito();
    } catch (err) {
        alert("Error en venta: " + err.message);
        console.error(err);
    }
}

// Guarda un cliente rapido sin salir de la pantalla de ventas.
document.getElementById("formClienteRapido").addEventListener("submit", async function (e) {
    e.preventDefault();
    const form = e.currentTarget;
    const datos = new FormData(form);

    try {
        const respuesta = await fetch("<?= site_url('clientes/guardar_ajax'); ?>", {
            method: "POST",
            body: datos,
            headers: { "Accept": "application/json" }
        });
        const data = await respuesta.json();

        if (!respuesta.ok || data.status !== "ok") {
            throw new Error(data.message || "No se pudo guardar el cliente");
        }

        const cliente = data.cliente;
        const select = document.getElementById("idCliente");
        const option = document.createElement("option");
        option.value = cliente.id_cliente;
        option.textContent = cliente.nombre + (cliente.documento ? " - " + cliente.documento : "");
        option.selected = true;
        select.appendChild(option);

        form.reset();
        $("#modalClienteRapido").modal("hide");
    } catch (err) {
        alert(err.message);
    }
});

// Filtra productos por nombre y categoria.
function filtrarProductos() {
    let input = document.getElementById("buscador").value.toLowerCase();
    let categoria = document.getElementById("filtroCategoria").value.toLowerCase();
    let productos = document.querySelectorAll(".producto");
    let visibles = 0;

    productos.forEach(p => {
        let nombre = (p.getAttribute("data-nombre") || "").toLowerCase();
        let cat = (p.getAttribute("data-categoria") || "").toLowerCase();
        let matchNombre = nombre.includes(input);
        let matchCategoria = (categoria === "" || cat === categoria);
        let mostrar = matchNombre && matchCategoria;
        p.style.display = mostrar ? "block" : "none";
        visibles += mostrar ? 1 : 0;
    });

    document.getElementById("productosVisibles").textContent = visibles;
    document.getElementById("sinProductos").classList.toggle("d-none", visibles > 0);
}

document.addEventListener("DOMContentLoaded", filtrarProductos);

// Oculta o muestra el panel del carrito.
function toggleCarrito() {
    let c = document.getElementById("contenidoCarrito");
    c.style.display = c.style.display === "none" ? "block" : "none";
}
</script>

<?php $this->load->view('template/footer'); ?>
