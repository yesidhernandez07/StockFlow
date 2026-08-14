<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Si no hay sesion activa, el usuario vuelve al login.
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        // Decide que panel cargar segun el rol guardado en sesion.
        $rol = $this->session->userdata('rol');

        if ($rol == 'Super Admin') {
            $this->load->view('dashboard_superadmin', $this->resumen_superadmin());
        } elseif ($rol == 'Administrador') {
            $this->load->view('dashboard_admin', $this->resumen_dashboard());
        } elseif ($rol == 'Cajero') {
            $this->load->view('dashboard_cajero', $this->resumen_dashboard());
        } else {
            $this->load->view('dashboard', $this->resumen_dashboard());
        }
    }

    private function resumen_superadmin() {
        // Resumen global del sistema completo para el dueno de StockFlow.
        return [
            'total_empresas' => $this->db->count_all_results('empresa'),
            'total_usuarios' => $this->db->count_all_results('usuarios'),
            'total_admins' => $this->db->where('rol', 'Administrador')->count_all_results('usuarios'),
            'total_cajeros' => $this->db->where('rol', 'Cajero')->count_all_results('usuarios'),
            'empresas_recientes' => $this->db
                ->order_by('id_empresa', 'DESC')
                ->limit(5)
                ->get('empresa')
                ->result()
        ];
    }

    private function resumen_dashboard() {
        // Resumen de una sola ferreteria; todo se filtra por id_empresa.
        $id_empresa = (int) $this->session->userdata('id_empresa');
        $hoy = date('Y-m-d');
        $mes = date('Y-m');

        // Total vendido hoy por usuarios de esta empresa.
        $ventas_hoy = $this->db
            ->select('COALESCE(SUM(ventas.total), 0) AS total')
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->where('DATE(ventas.fecha) = ' . $this->db->escape($hoy), NULL, FALSE)
            ->get()
            ->row();

        // Total vendido en el mes actual por la empresa.
        $ventas_mes = $this->db
            ->select('COALESCE(SUM(ventas.total), 0) AS total')
            ->from('ventas')
            ->join('usuarios', 'usuarios.id_usuario = ventas.id_usuario')
            ->where('usuarios.id_empresa', $id_empresa)
            ->where('ventas.estado', 1)
            ->where("DATE_FORMAT(ventas.fecha, '%Y-%m') = " . $this->db->escape($mes), NULL, FALSE)
            ->get()
            ->row();

        // Productos recientes con el nombre de la categoria para la tabla del panel.
        $productos_recientes = $this->db
            ->select('productos.*, categorias.nombre AS categoria')
            ->from('productos')
            ->join('categorias', 'categorias.id_categoria = productos.id_categoria AND categorias.id_empresa = productos.id_empresa', 'left')
            ->where('productos.id_empresa', $id_empresa)
            ->order_by('productos.id_producto', 'DESC')
            ->limit(5)
            ->get()
            ->result();

        return [
            'ventas_hoy' => (float) $ventas_hoy->total,
            'ventas_mes' => (float) $ventas_mes->total,
            'total_productos' => $this->db->where('id_empresa', $id_empresa)->count_all_results('productos'),
            'total_clientes' => $this->db->where('id_empresa', $id_empresa)->count_all_results('clientes'),
            'stock_bajo_count' => $this->db
                ->where('id_empresa', $id_empresa)
                ->where('stock <= stock_minimo', NULL, FALSE)
                ->count_all_results('productos'),
            'caja_abierta' => $this->db
                ->where('id_empresa', $id_empresa)
                ->where('estado', 1)
                ->get('caja')
                ->row(),
            'productos_recientes' => $productos_recientes
        ];
    }
}
