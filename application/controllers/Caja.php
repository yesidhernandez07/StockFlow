<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Caja extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Solo usuarios autenticados pueden ver o mover la caja.
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        // Todas las consultas de caja se amarran a la empresa activa.
        $id_empresa = (int) $this->session->userdata('id_empresa');

        // Busca si existe una caja abierta para mostrar el panel de cierre.
        $data['caja_abierta'] = $this->db
            ->select('caja.*, usuarios.nombre AS usuario')
            ->from('caja')
            ->join('usuarios', 'usuarios.id_usuario = caja.id_usuario')
            ->where('caja.id_empresa', $id_empresa)
            ->where('caja.estado', 1)
            ->get()
            ->row();

        // Historial completo de aperturas/cierres de la empresa actual.
        $data['cajas'] = $this->db
            ->select('caja.*, usuarios.nombre AS usuario')
            ->from('caja')
            ->join('usuarios', 'usuarios.id_usuario = caja.id_usuario')
            ->where('caja.id_empresa', $id_empresa)
            ->order_by('caja.fecha_apertura', 'DESC')
            ->get()
            ->result();

        $this->load->view('caja_vista', $data);
    }

    public function abrir() {
        // Evita abrir dos cajas activas al mismo tiempo para la misma empresa.
        $id_empresa = (int) $this->session->userdata('id_empresa');

        $existe = $this->db
            ->where('id_empresa', $id_empresa)
            ->where('estado', 1)
            ->count_all_results('caja');

        if ($existe == 0) {
            // Registra apertura con usuario, hora local y monto inicial.
            $this->db->insert('caja', [
                'id_empresa' => $id_empresa,
                'id_usuario' => (int) $this->session->userdata('id_usuario'),
                'fecha_apertura' => date('Y-m-d H:i:s'),
                'monto_inicial' => max(0, (float) $this->input->post('monto_inicial')),
                'estado' => 1
            ]);
        }

        redirect('caja');
    }

    public function cerrar($id_caja) {
        // Cierra solo la caja abierta de la empresa del usuario logueado.
        $id_empresa = (int) $this->session->userdata('id_empresa');

        $this->db->where('id_caja', (int) $id_caja);
        $this->db->where('id_empresa', $id_empresa);
        $this->db->where('estado', 1);
        $this->db->update('caja', [
            'fecha_cierre' => date('Y-m-d H:i:s'),
            'monto_final' => max(0, (float) $this->input->post('monto_final')),
            'estado' => 0
        ]);

        redirect('caja');
    }
}
