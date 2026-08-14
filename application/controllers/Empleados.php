<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Empleados extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        if ($this->session->userdata('rol') != 'Administrador') {
            redirect('dashboard');
        }

        $this->asegurar_columna_foto();
        $this->asegurar_columna_creador();
        $this->asegurar_indice_usuario_unico();
    }

    public function index() {
        // Lista los empleados registrados para la empresa del administrador.
        $data['empleados'] = $this->db
            ->where('id_empresa', $this->session->userdata('id_empresa'))
            ->where('rol !=', 'Super Admin')
            ->order_by('nombre', 'ASC')
            ->get('usuarios')
            ->result();

        $this->load->view('empleados_vista', $data);
    }

    public function guardar() {
        // Crea un usuario nuevo que podra iniciar sesion en StockFlow.
        $datos = $this->datos_empleado(TRUE);
        $error = $this->validar_empleado($datos, TRUE);

        if ($error) {
            $this->session->set_flashdata('error', $error);
            redirect('empleados');
        }

        $datos['creado_por'] = (int) $this->session->userdata('id_usuario');
        $this->db->insert('usuarios', $datos);

        $this->session->set_flashdata('mensaje', 'Empleado creado correctamente.');
        redirect('empleados');
    }

    public function actualizar($id_usuario) {
        // Actualiza datos basicos; si la contrasena viene vacia se conserva la actual.
        $datos = $this->datos_empleado(FALSE);
        $error = $this->validar_empleado($datos, FALSE, (int) $id_usuario);

        if ($error) {
            $this->session->set_flashdata('error', $error);
            redirect('empleados');
        }

        if ((int) $id_usuario === (int) $this->session->userdata('id_usuario')) {
            $datos['rol'] = 'Administrador';
        }

        $this->db->where('id_usuario', (int) $id_usuario);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->where('rol !=', 'Super Admin');
        $this->db->update('usuarios', $datos);

        if ((int) $id_usuario === (int) $this->session->userdata('id_usuario')) {
            $this->session->set_userdata([
                'nombre' => $datos['nombre'],
                'usuario' => $datos['usuario'],
                'rol' => $datos['rol']
            ]);
        }

        $this->session->set_flashdata('mensaje', 'Empleado actualizado correctamente.');
        redirect('empleados');
    }

    public function eliminar($id_usuario) {
        // Permite limpiar cuentas de la empresa sin borrar al administrador activo.
        $id_usuario = (int) $id_usuario;

        if ($id_usuario === (int) $this->session->userdata('id_usuario')) {
            redirect('empleados');
        }

        $this->db->db_debug = FALSE;
        $this->db->where('id_usuario', $id_usuario);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        $this->db->where('rol !=', 'Super Admin');
        $this->db->delete('usuarios');

        $this->session->set_flashdata('mensaje', 'Empleado eliminado correctamente.');
        redirect('empleados');
    }

    private function datos_empleado($crear) {
        // Normaliza los datos del formulario antes de guardarlos en usuarios.
        $datos = [
            'id_empresa' => (int) $this->session->userdata('id_empresa'),
            'nombre' => trim($this->input->post('nombre')),
            'usuario' => trim($this->input->post('usuario')),
            'rol' => in_array($this->input->post('rol'), ['Administrador', 'Cajero'], TRUE)
                ? $this->input->post('rol')
                : 'Cajero'
        ];

        $contrasena = trim($this->input->post('contrasena'));
        if ($crear || $contrasena !== '') {
            $datos['contrasena'] = $contrasena;
        }

        return $datos;
    }

    private function validar_empleado($datos, $crear, $id_usuario = 0) {
        if ($datos['nombre'] === '') {
            return 'El nombre del empleado es obligatorio.';
        }

        if ($datos['usuario'] === '') {
            return 'El usuario del empleado es obligatorio.';
        }

        if ($crear && (!isset($datos['contrasena']) || trim($datos['contrasena']) === '')) {
            return 'La contrasena del empleado es obligatoria.';
        }

        if ($this->usuario_existe($datos['usuario'], $id_usuario)) {
            return 'Ese usuario ya existe en el sistema. Usa uno diferente para evitar cruces entre empresas.';
        }

        return NULL;
    }

    private function usuario_existe($usuario, $id_usuario = 0) {
        $this->db->where('usuario', trim($usuario));

        if ((int) $id_usuario > 0) {
            $this->db->where('id_usuario !=', (int) $id_usuario);
        }

        return $this->db->count_all_results('usuarios') > 0;
    }

    private function asegurar_columna_foto() {
        // Mantiene compatibilidad con bases de datos antiguas que no tienen foto_perfil.
        $campo = $this->db
            ->query("SHOW COLUMNS FROM usuarios LIKE 'foto_perfil'")
            ->row();

        if (!$campo) {
            $this->db->query("ALTER TABLE usuarios ADD foto_perfil VARCHAR(255) NULL");
        }
    }

    private function asegurar_columna_creador() {
        // Guarda que administrador creo una cuenta para futuras auditorias.
        $campo = $this->db
            ->query("SHOW COLUMNS FROM usuarios LIKE 'creado_por'")
            ->row();

        if (!$campo) {
            $this->db->query("ALTER TABLE usuarios ADD creado_por INT(11) NULL");
        }
    }

    private function asegurar_indice_usuario_unico() {
        $existe = $this->db
            ->query("SHOW INDEX FROM usuarios WHERE Key_name = 'uk_usuarios_usuario'")
            ->row();

        if ($existe) {
            return;
        }

        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->query("ALTER TABLE usuarios ADD UNIQUE KEY uk_usuarios_usuario (usuario)");
        $this->db->db_debug = $debug;
    }
}
