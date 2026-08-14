<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reportes extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Los reportes necesitan una sesion para saber que empresa consultar.
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        // Periodos base usados por las tarjetas y tablas del reporte.
        $id_empresa = (int) $this->session->userdata('id_empresa');
        $hoy = date('Y-m-d');
        $mes = date('Y-m');

        // Indicadores principales que aparecen en las tarjetas superiores.
        $data['ventas_hoy'] = $this->total_ventas("DATE(ventas.fecha) = " . $this->db->escape($hoy), $id_empresa);
        $data['ventas_mes'] = $this->total_ventas("DATE_FORMAT(ventas.fecha, '%Y-%m') = " . $this->db->escape($mes), $id_empresa);
        $data['cantidad_ventas_hoy'] = $this->cantidad_ventas("DATE(ventas.fecha) = " . $this->db->escape($hoy), $id_empresa);

        // Productos que ya llegaron o pasaron su stock minimo.
        $data['stock_bajo'] = $this->db
            ->select('productos.*, categorias.nombre AS categoria')
            ->from('productos')
            ->join('categorias', 'categorias.id_categoria = productos.id_categoria', 'left')
            ->where('productos.id_empresa', $id_empresa)
            ->where('productos.stock <= productos.stock_minimo', NULL, FALSE)
            ->order_by('productos.stock', 'ASC')
            ->get()
            ->result();

        // Ranking de productos con mas movimiento en ventas activas.
        $data['productos_mas_vendidos'] = $this->db
            ->select('productos.nombre, SUM(detalle_ventas.cantidad) AS cantidad, SUM(detalle_ventas.subtotal) AS total')
            ->from('detalle_ventas')
            ->join('ventas', 'ventas.id_venta = detalle_ventas.id_venta')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->join('productos', 'productos.id_producto = detalle_ventas.id_producto')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->group_by('productos.id_producto')
            ->order_by('cantidad', 'DESC')
            ->limit(10)
            ->get()
            ->result();

        // Resumen de ventas por dia para comparar los ultimos movimientos.
        $data['ventas_por_dia'] = $this->db
            ->select("DATE(ventas.fecha) AS periodo, COUNT(*) AS cantidad, COALESCE(SUM(ventas.total), 0) AS total", FALSE)
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->group_by("DATE(ventas.fecha)")
            ->order_by('periodo', 'DESC')
            ->limit(30)
            ->get()
            ->result();

        // Resumen mensual para ver temporadas o meses con mejor venta.
        $data['ventas_por_mes'] = $this->db
            ->select("DATE_FORMAT(ventas.fecha, '%Y-%m') AS periodo, COUNT(*) AS cantidad, COALESCE(SUM(ventas.total), 0) AS total", FALSE)
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->group_by("DATE_FORMAT(ventas.fecha, '%Y-%m')")
            ->order_by('periodo', 'DESC')
            ->limit(12)
            ->get()
            ->result();

        $this->load->view('reportes_vista', $data);
    }

    private function total_ventas($where, $id_empresa) {
        // Suma ventas activas de una empresa usando una condicion de fecha externa.
        $row = $this->db
            ->select('COALESCE(SUM(ventas.total), 0) AS total')
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->where($where)
            ->get()
            ->row();

        return (float) $row->total;
    }

    private function cantidad_ventas($where, $id_empresa) {
        // Cuenta ventas activas de una empresa usando una condicion de fecha externa.
        return $this->db
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->where($where)
            ->count_all_results();
    }
}
