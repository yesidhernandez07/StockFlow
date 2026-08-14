<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Superadmin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        if ($this->session->userdata('rol') != 'Super Admin') {
            redirect('dashboard');
        }

        $this->asegurar_columnas_empresa();
        $this->asegurar_indices_unicos();
    }

    public function empresas() {
        // Lista todas las ferreterias creadas en el sistema.
        $data['empresas'] = $this->db
            ->order_by('nombre', 'ASC')
            ->get('empresa')
            ->result();

        $data['administradores'] = $this->db
            ->where('rol', 'Administrador')
            ->order_by('nombre', 'ASC')
            ->get('usuarios')
            ->result();

        $this->load->view('superadmin_empresas_vista', $data);
    }

    public function guardar_empresa() {
        // Crea una ferreteria y, opcionalmente, su administrador principal.
        $datos_empresa = $this->datos_empresa();
        $error_empresa = $this->validar_empresa($datos_empresa);

        if ($error_empresa) {
            $this->session->set_flashdata('error', $error_empresa);
            redirect('superadmin/empresas');
        }

        $nombre_admin = trim($this->input->post('admin_nombre'));
        $usuario_admin = trim($this->input->post('admin_usuario'));
        $clave_admin = trim($this->input->post('admin_contrasena'));

        if ($nombre_admin !== '' || $usuario_admin !== '' || $clave_admin !== '') {
            if ($nombre_admin === '' || $usuario_admin === '' || $clave_admin === '') {
                $this->session->set_flashdata('error', 'Completa nombre, usuario y contrasena del administrador, o deja los tres campos vacios.');
                redirect('superadmin/empresas');
            }

            if ($this->usuario_existe($usuario_admin)) {
                $this->session->set_flashdata('error', 'Ese usuario ya existe en otra cuenta. Usa un usuario diferente.');
                redirect('superadmin/empresas');
            }
        }

        $this->db->insert('empresa', $datos_empresa);
        $id_empresa = (int) $this->db->insert_id();

        if ($id_empresa > 0 && $nombre_admin !== '' && $usuario_admin !== '' && $clave_admin !== '') {
            $this->db->insert('usuarios', [
                'id_empresa' => $id_empresa,
                'nombre' => $nombre_admin,
                'usuario' => $usuario_admin,
                'contrasena' => $clave_admin,
                'rol' => 'Administrador'
            ]);
        }

        $this->session->set_flashdata('mensaje', 'Ferreteria creada correctamente.');
        redirect('superadmin/empresas');
    }

    public function actualizar_empresa($id_empresa) {
        // Edita datos basicos de una ferreteria.
        $datos_empresa = $this->datos_empresa();
        $error_empresa = $this->validar_empresa($datos_empresa, (int) $id_empresa);

        if ($error_empresa) {
            $this->session->set_flashdata('error', $error_empresa);
            redirect('superadmin/empresas');
        }

        $this->db->where('id_empresa', (int) $id_empresa);
        $this->db->update('empresa', $datos_empresa);

        $this->session->set_flashdata('mensaje', 'Ferreteria actualizada correctamente.');
        redirect('superadmin/empresas');
    }

    public function guardar_admin($id_empresa) {
        // Crea otro administrador para una ferreteria existente.
        $usuario = trim($this->input->post('usuario'));

        if ($this->usuario_existe($usuario)) {
            $this->session->set_flashdata('error', 'Ese usuario ya existe en el sistema. Usa uno diferente.');
            redirect('superadmin/empresas');
        }

        $this->db->insert('usuarios', [
            'id_empresa' => (int) $id_empresa,
            'nombre' => trim($this->input->post('nombre')),
            'usuario' => $usuario,
            'contrasena' => trim($this->input->post('contrasena')),
            'rol' => 'Administrador'
        ]);

        $this->session->set_flashdata('mensaje', 'Administrador creado correctamente.');
        redirect('superadmin/empresas');
    }

    public function actualizar_admin($id_usuario) {
        // Soporte al cliente: el Super Admin puede ayudar a recuperar acceso.
        $datos = [
            'nombre' => trim($this->input->post('nombre')),
            'usuario' => trim($this->input->post('usuario'))
        ];

        $contrasena = trim($this->input->post('contrasena'));
        if ($contrasena !== '') {
            $datos['contrasena'] = $contrasena;
        }

        if ($this->usuario_existe($datos['usuario'], (int) $id_usuario)) {
            $this->session->set_flashdata('error', 'Ese usuario ya existe en el sistema. Usa uno diferente.');
            redirect('superadmin/empresas');
        }

        $this->db->where('id_usuario', (int) $id_usuario);
        $this->db->where('rol', 'Administrador');
        $this->db->update('usuarios', $datos);

        $this->session->set_flashdata('mensaje', 'Administrador actualizado correctamente.');
        redirect('superadmin/empresas');
    }

    private function datos_empresa() {
        // Datos principales de la ferreteria. El logo se puede manejar aparte despues.
        return [
            'nombre' => trim($this->input->post('nombre')),
            'nit' => trim($this->input->post('nit')),
            'telefono' => trim($this->input->post('telefono')),
            'email' => trim($this->input->post('email')),
            'direccion' => trim($this->input->post('direccion'))
        ];
    }

    private function asegurar_columnas_empresa() {
        // Agrega columnas usadas por la vista si una base antigua no las tiene.
        $columnas = ['telefono' => 'VARCHAR(50) NULL', 'email' => 'VARCHAR(120) NULL', 'direccion' => 'VARCHAR(180) NULL', 'logo' => 'VARCHAR(255) NULL'];

        foreach ($columnas as $nombre => $tipo) {
            $existe = $this->db
                ->query("SHOW COLUMNS FROM empresa LIKE " . $this->db->escape($nombre))
                ->row();

            if (!$existe) {
                $this->db->query("ALTER TABLE empresa ADD {$nombre} {$tipo}");
            }
        }
    }

    private function validar_empresa($datos, $id_empresa = 0) {
        if ($datos['nombre'] === '') {
            return 'El nombre de la ferreteria es obligatorio.';
        }

        if ($datos['nit'] === '') {
            return 'El NIT de la ferreteria es obligatorio.';
        }

        if ($datos['email'] !== '' && !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            return 'El correo de la ferreteria no tiene un formato valido.';
        }

        if ($this->empresa_existe('nombre', $datos['nombre'], $id_empresa)) {
            return 'Ya existe una ferreteria con ese nombre.';
        }

        if ($this->empresa_existe('nit', $datos['nit'], $id_empresa)) {
            return 'Ya existe una ferreteria con ese NIT.';
        }

        return NULL;
    }

    private function empresa_existe($campo, $valor, $id_empresa = 0) {
        $this->db->where($campo, $valor);

        if ((int) $id_empresa > 0) {
            $this->db->where('id_empresa !=', (int) $id_empresa);
        }

        return $this->db->count_all_results('empresa') > 0;
    }

    private function usuario_existe($usuario, $id_usuario = 0) {
        if (trim($usuario) === '') {
            return TRUE;
        }

        $this->db->where('usuario', trim($usuario));

        if ((int) $id_usuario > 0) {
            $this->db->where('id_usuario !=', (int) $id_usuario);
        }

        return $this->db->count_all_results('usuarios') > 0;
    }

    private function asegurar_indices_unicos() {
        $this->crear_indice_unico('empresa', 'uk_empresa_nombre', 'nombre');
        $this->crear_indice_unico('empresa', 'uk_empresa_nit', 'nit');
        $this->crear_indice_unico('usuarios', 'uk_usuarios_usuario', 'usuario');
    }

    private function crear_indice_unico($tabla, $indice, $campo) {
        $existe = $this->db
            ->query("SHOW INDEX FROM {$tabla} WHERE Key_name = " . $this->db->escape($indice))
            ->row();

        if ($existe) {
            return;
        }

        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->query("ALTER TABLE {$tabla} ADD UNIQUE KEY {$indice} ({$campo})");
        $this->db->db_debug = $debug;
    }
}
