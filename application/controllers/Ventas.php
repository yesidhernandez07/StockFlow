<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ventas extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $rol = $this->session->userdata('rol');
        if ($rol != 'Administrador' && $rol != 'Cajero') {
            redirect('dashboard');
        }
    }

    public function index() {
        $this->load->model('Producto_model');
        $this->load->model('Categoria_model');

        $id_empresa = (int) $this->session->userdata('id_empresa');
        $this->obtener_consumidor_final($id_empresa);

        // Carga los datos necesarios para armar la pantalla de ventas.
        $data['productos'] = $this->Producto_model->obtenerConCategoria();
        $data['categorias'] = $this->Categoria_model->obtener();
        $data['clientes'] = $this->db
            ->where('id_empresa', $id_empresa)
            ->where('documento !=', 'GENERAL')
            ->order_by('nombre', 'ASC')
            ->get('clientes')
            ->result();
        $data['consumidor_final_id'] = $this->obtener_consumidor_final($id_empresa);
        $data['caja_abierta'] = $this->caja_abierta($id_empresa);

        $this->load->view('ventas_vista', $data);
    }

    public function historial() {
        $id_empresa = (int) $this->session->userdata('id_empresa');

        $data['ventas'] = $this->db
            ->select('ventas.*, usuarios.nombre AS usuario, clientes.nombre AS cliente')
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->join('clientes', 'clientes.id_cliente = ventas.id_cliente')
            ->where('usuarios.id_empresa', $id_empresa)
            ->order_by('ventas.fecha', 'DESC')
            ->get()
            ->result();

        $this->load->view('ventas_historial_vista', $data);
    }

    public function detalle($id_venta) {
        $venta = $this->obtener_venta($id_venta);

        if (!$venta) {
            show_404();
        }

        $data['venta'] = $venta;
        $data['detalles'] = $this->obtener_detalles($id_venta);
        $this->normalizar_total($data['venta'], $data['detalles']);

        $this->load->view('ventas_detalle_vista', $data);
    }

    public function ticket($id_venta) {
        $venta = $this->obtener_venta($id_venta);

        if (!$venta) {
            show_404();
        }

        $data['venta'] = $venta;
        $data['detalles'] = $this->obtener_detalles($id_venta);
        $this->normalizar_total($data['venta'], $data['detalles']);
        $data['empresa'] = $this->db
            ->where('id_empresa', $this->session->userdata('id_empresa'))
            ->get('empresa')
            ->row();

        $this->load->view('ventas_ticket_vista', $data);
    }

    public function anular($id_venta) {
        $venta = $this->obtener_venta($id_venta);

        if (!$venta || (int) $venta->estado === 0) {
            redirect('ventas/historial');
        }

        $detalles = $this->obtener_detalles($id_venta);
        $this->db->trans_begin();

        foreach ($detalles as $detalle) {
            $this->db->set('stock', 'stock + ' . (int) $detalle->cantidad, FALSE);
            $this->db->where('id_producto', $detalle->id_producto);
            $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
            $this->db->update('productos');
        }

        $this->db->where('id_venta', $id_venta);
        $this->db->update('ventas', ['estado' => 0]);

        $this->db->set('total_ventas', 'GREATEST(total_ventas - ' . (float) $venta->total . ', 0)', FALSE);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->where('estado', 1);
        $this->db->update('caja');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        redirect('ventas/historial');
    }

    public function guardar() {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        // Recibe la venta enviada desde JavaScript y responde siempre en JSON.
        $this->output->set_content_type('application/json');
        $this->db->db_debug = FALSE;

        $json = file_get_contents('php://input');
        $payload = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->responder_error('JSON invalido: ' . json_last_error_msg());
        }

        $carrito = isset($payload['carrito']) ? $payload['carrito'] : $payload;
        $metodo_pago = isset($payload['metodo_pago']) ? trim($payload['metodo_pago']) : 'Efectivo';
        $id_cliente = isset($payload['id_cliente']) ? (int) $payload['id_cliente'] : 0;

        if (!is_array($carrito) || empty($carrito)) {
            return $this->responder_error('El carrito esta vacio.');
        }

        $id_usuario = (int) $this->session->userdata('id_usuario');
        $id_empresa = (int) $this->session->userdata('id_empresa');

        if ($id_usuario <= 0 || $id_empresa <= 0) {
            return $this->responder_error('Sesion invalida. Inicia sesion nuevamente.');
        }

        if (!$this->caja_abierta($id_empresa)) {
            return $this->responder_error('La caja del dia esta cerrada. Ve a Caja, ingresa el monto inicial y pulsa Abrir caja antes de finalizar ventas.');
        }

        if ($id_cliente <= 0) {
            $id_cliente = $this->obtener_consumidor_final($id_empresa);
        }

        // Valida que la venta pertenezca a la empresa y tenga datos confiables.
        if (!$this->cliente_pertenece_empresa($id_cliente, $id_empresa)) {
            return $this->responder_error('Cliente invalido para esta empresa.');
        }

        if (!in_array($metodo_pago, ['Efectivo', 'Transferencia', 'Tarjeta'], TRUE)) {
            return $this->responder_error('Metodo de pago invalido.');
        }

        $this->db->trans_begin();

        // Primero crea la venta en cero; al final se actualiza con el total real.
        $venta_ok = $this->db->insert('ventas', [
            'id_usuario' => $id_usuario,
            'id_cliente' => $id_cliente,
            'fecha' => date('Y-m-d H:i:s'),
            'total' => 0,
            'metodo_pago' => $metodo_pago,
            'estado' => 1
        ]);

        $id_venta = (int) $this->db->insert_id();

        if (!$venta_ok || $id_venta <= 0) {
            $this->db->trans_rollback();
            return $this->responder_error($this->mensaje_error_db('No se pudo crear la venta.'));
        }

        $total_venta = 0;

        // Recorre el carrito, guarda el detalle y descuenta inventario producto por producto.
        foreach ($carrito as $item) {
            $id_producto = isset($item['id']) ? (int) $item['id'] : 0;
            $cantidad = isset($item['cantidad']) ? (int) $item['cantidad'] : 0;

            if ($id_producto <= 0 || $cantidad <= 0) {
                $this->db->trans_rollback();
                return $this->responder_error('Producto o cantidad invalida.');
            }

            $producto = $this->db
                ->where('id_producto', $id_producto)
                ->where('id_empresa', $id_empresa)
                ->get('productos')
                ->row();

            if (!$producto) {
                $this->db->trans_rollback();
                return $this->responder_error('Producto no encontrado.');
            }

            if ((int) $producto->stock < $cantidad) {
                $this->db->trans_rollback();
                return $this->responder_error('Stock insuficiente para ' . $producto->nombre . '.');
            }

            $precio = (float) $producto->precio_venta;
            $subtotal = $precio * $cantidad;
            $total_venta += $subtotal;

            $detalle_ok = $this->db->insert('detalle_ventas', [
                'id_venta' => $id_venta,
                'id_producto' => $id_producto,
                'cantidad' => $cantidad,
                'precio' => $precio,
                'subtotal' => $subtotal
            ]);

            if (!$detalle_ok) {
                $this->db->trans_rollback();
                return $this->responder_error($this->mensaje_error_db('No se pudo guardar el detalle de la venta.'));
            }

            $this->db->set('stock', 'stock - ' . $cantidad, FALSE);
            $this->db->where('id_producto', $id_producto);
            $this->db->where('id_empresa', $id_empresa);
            $this->db->where('stock >=', $cantidad);
            $stock_ok = $this->db->update('productos');

            if (!$stock_ok || $this->db->affected_rows() !== 1) {
                $this->db->trans_rollback();
                return $this->responder_error($this->mensaje_error_db('No se pudo descontar el stock de ' . $producto->nombre . '.'));
            }
        }

        $this->db->where('id_venta', $id_venta);
        $this->db->update('ventas', ['total' => $total_venta]);

        // Suma la venta a la caja que esta abierta en ese momento.
        $this->db->set('total_ventas', 'total_ventas + ' . $total_venta, FALSE);
        $this->db->where('id_empresa', $id_empresa);
        $this->db->where('estado', 1);
        $this->db->update('caja');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->responder_error('Error al guardar la venta en la base de datos.');
        }

        $this->db->trans_commit();

        return $this->output->set_output(json_encode([
            'status' => 'ok',
            'id_venta' => $id_venta,
            'ticket_url' => site_url('ventas/ticket/' . $id_venta)
        ]));
    }

    private function obtener_venta($id_venta) {
        return $this->db
            ->select('ventas.*, usuarios.nombre AS usuario, clientes.nombre AS cliente, clientes.documento AS documento')
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->join('clientes', 'clientes.id_cliente = ventas.id_cliente')
            ->where('ventas.id_venta', (int) $id_venta)
            ->where('usuarios.id_empresa', $this->session->userdata('id_empresa'))
            ->get()
            ->row();
    }

    private function obtener_detalles($id_venta) {
        return $this->db
            ->select('detalle_ventas.*, productos.nombre AS producto')
            ->from('detalle_ventas')
            ->join('productos', 'productos.id_producto = detalle_ventas.id_producto')
            ->where('detalle_ventas.id_venta', (int) $id_venta)
            ->where('productos.id_empresa', $this->session->userdata('id_empresa'))
            ->get()
            ->result();
    }

    private function caja_abierta($id_empresa) {
        return $this->db
            ->where('id_empresa', $id_empresa)
            ->where('estado', 1)
            ->get('caja')
            ->row();
    }

    private function cliente_pertenece_empresa($id_cliente, $id_empresa) {
        return $this->db
            ->where('id_cliente', $id_cliente)
            ->where('id_empresa', $id_empresa)
            ->count_all_results('clientes') > 0;
    }

    private function responder_error($mensaje) {
        $this->output->set_status_header(400);
        return $this->output->set_output(json_encode([
            'status' => 'error',
            'message' => $mensaje
        ]));
    }

    private function mensaje_error_db($mensaje) {
        $error = $this->db->error();

        if (!empty($error['message'])) {
            return $mensaje . ' SQL: ' . $error['message'];
        }

        return $mensaje;
    }

    private function normalizar_total(&$venta, $detalles) {
        // Corrige la visualizacion si una venta antigua quedo con total en cero.
        if (!$venta || (float) $venta->total > 0) {
            return;
        }

        $total = 0;
        foreach ($detalles as $detalle) {
            $total += (float) $detalle->subtotal;
        }

        $venta->total = $total;
    }

    private function obtener_consumidor_final($id_empresa) {
        // Cliente interno usado cuando el comprador no entrega datos personales.
        $cliente = $this->db
            ->where('id_empresa', $id_empresa)
            ->where('documento', 'GENERAL')
            ->get('clientes')
            ->row();

        if ($cliente) {
            return (int) $cliente->id_cliente;
        }

        $ok = $this->db->insert('clientes', [
            'id_empresa' => $id_empresa,
            'nombre' => 'Consumidor final',
            'documento' => 'GENERAL',
            'telefono' => '',
            'direccion' => ''
        ]);

        if (!$ok) {
            return 0;
        }

        return (int) $this->db->insert_id();
    }
}
