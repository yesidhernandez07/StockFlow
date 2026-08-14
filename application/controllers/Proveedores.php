<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proveedores extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        if ($this->session->userdata('rol') != 'Administrador') {
            redirect('dashboard');
        }

        $this->asegurar_tabla();
    }

    public function index() {
        // Muestra solo los proveedores asociados a la empresa actual.
        $data['proveedores'] = $this->db
            ->where('id_empresa', $this->session->userdata('id_empresa'))
            ->order_by('nombre', 'ASC')
            ->get('proveedores')
            ->result();

        $this->load->view('proveedores_vista', $data);
    }

    public function guardar() {
        // Registra un proveedor nuevo para compras o reposicion de inventario.
        $this->db->insert('proveedores', $this->datos_proveedor());
        redirect('proveedores');
    }

    public function actualizar($id_proveedor) {
        // Edita los datos de contacto del proveedor seleccionado.
        $this->db->where('id_proveedor', (int) $id_proveedor);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->update('proveedores', $this->datos_proveedor());

        redirect('proveedores');
    }

    public function eliminar($id_proveedor) {
        // Elimina el proveedor solo si pertenece a la empresa del usuario.
        $this->db->where('id_proveedor', (int) $id_proveedor);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->delete('proveedores');

        redirect('proveedores');
    }

    private function datos_proveedor() {
        // Agrupa los campos del formulario para reutilizarlos al crear y editar.
        return [
            'id_empresa' => (int) $this->session->userdata('id_empresa'),
            'nombre' => trim($this->input->post('nombre')),
            'contacto' => trim($this->input->post('contacto')),
            'telefono' => trim($this->input->post('telefono')),
            'email' => trim($this->input->post('email')),
            'direccion' => trim($this->input->post('direccion')),
            'observaciones' => trim($this->input->post('observaciones'))
        ];
    }

    private function asegurar_tabla() {
        // Crea la tabla si el proyecto se instala en una base de datos vieja.
        $this->db->query("
            CREATE TABLE IF NOT EXISTS proveedores (
                id_proveedor INT(11) NOT NULL AUTO_INCREMENT,
                id_empresa INT(11) NOT NULL,
                nombre VARCHAR(150) NOT NULL,
                contacto VARCHAR(120) NULL,
                telefono VARCHAR(50) NULL,
                email VARCHAR(120) NULL,
                direccion VARCHAR(180) NULL,
                observaciones TEXT NULL,
                creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id_proveedor),
                KEY idx_proveedores_empresa (id_empresa)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }
}
