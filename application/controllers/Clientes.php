<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clientes extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Protege el modulo para que solo entren usuarios con sesion activa.
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        // Lista clientes reales de la empresa; oculta el cliente interno GENERAL.
        $data['clientes'] = $this->db
            ->where('id_empresa', $this->session->userdata('id_empresa'))
            ->where('documento !=', 'GENERAL')
            ->order_by('nombre', 'ASC')
            ->get('clientes')
            ->result();

        $this->load->view('clientes_vista', $data);
    }

    public function guardar() {
        // Guarda un cliente creado desde el modulo de clientes.
        $this->db->insert('clientes', $this->datos_cliente());
        redirect('clientes');
    }

    public function guardar_ajax() {
        // Respuesta JSON usada por la venta rapida sin salir del punto de venta.
        $this->output->set_content_type('application/json');

        $datos = $this->datos_cliente();
        if ($datos['nombre'] === '') {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode(['status' => 'error', 'message' => 'El nombre del cliente es obligatorio.']));
        }

        if ($datos['documento'] === '') {
            // Mantiene documento unico aunque el comprador no lo entregue.
            $datos['documento'] = 'SIN-DOCUMENTO-' . time();
        }

        $ok = $this->db->insert('clientes', $datos);

        if (!$ok) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode(['status' => 'error', 'message' => 'No se pudo guardar el cliente.']));
        }

        return $this->output->set_output(json_encode([
            'status' => 'ok',
            'cliente' => [
                'id_cliente' => (int) $this->db->insert_id(),
                'nombre' => $datos['nombre'],
                'documento' => strpos($datos['documento'], 'SIN-DOCUMENTO-') === 0 ? '' : $datos['documento']
            ]
        ]));
    }

    public function actualizar($id_cliente) {
        // Actualiza solo clientes de la empresa activa para mantener multiempresa.
        $this->db->where('id_cliente', (int) $id_cliente);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->update('clientes', $this->datos_cliente());

        redirect('clientes');
    }

    public function eliminar($id_cliente) {
        // Evita mostrar errores SQL si el cliente tiene restricciones por ventas.
        $this->db->db_debug = FALSE;
        $this->db->where('id_cliente', (int) $id_cliente);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->where('documento !=', 'GENERAL');
        $this->db->delete('clientes');

        redirect('clientes');
    }

    private function datos_cliente() {
        // Normaliza datos del formulario y asigna la empresa actual.
        return [
            'id_empresa' => (int) $this->session->userdata('id_empresa'),
            'nombre' => trim($this->input->post('nombre')),
            'documento' => trim($this->input->post('documento')),
            'telefono' => trim($this->input->post('telefono')),
            'direccion' => trim($this->input->post('direccion'))
        ];
    }
}
