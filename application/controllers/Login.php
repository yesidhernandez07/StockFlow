<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Modelo encargado de buscar usuarios y datos de empresa.
        $this->load->model('Usuario_model');

        // Asegura sesiones y helper de URL aunque no esten en autoload.
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        // Muestra el formulario de acceso.
        $this->load->view('login_vista');
    }

    public function salir() {
        // Destruye la sesion y devuelve al login.
        $this->session->sess_destroy();
        redirect('login');
    }

    public function ingresar() {
        // Recibe credenciales del formulario de login.
        $usuario = $this->input->post('usuario');
        $contrasena = $this->input->post('contrasena');

        // Busca usuario y datos de empresa relacionados.
        $usuario_existe = $this->Usuario_model->login($usuario);

        // Valida usuario y contrasena tal como estan guardados en la BD.
        if ($usuario_existe && $usuario_existe->contrasena === $contrasena) {
            $es_super_admin = $usuario_existe->rol === 'Super Admin';

            if ($es_super_admin) {
                $this->normalizar_super_admin_global($usuario_existe->id_usuario);
            }

            // Arma la sesion. Super Admin no pertenece a una ferreteria concreta.
            $datos_sesion = array(
                'id_usuario' => $usuario_existe->id_usuario,
                'id_empresa' => $es_super_admin ? 0 : $usuario_existe->id_empresa,
                'nombre' => $usuario_existe->nombre,
                'usuario' => $usuario_existe->usuario,
                'rol' => $usuario_existe->rol,
                'empresa_nombre' => $es_super_admin ? '' : $usuario_existe->empresa_nombre,
                'empresa_nit' => $es_super_admin ? '' : $usuario_existe->empresa_nit,
                'empresa_logo' => $es_super_admin ? '' : $usuario_existe->empresa_logo,
                'foto_perfil' => isset($usuario_existe->foto_perfil) ? $usuario_existe->foto_perfil : '',
                'logged_in' => TRUE
            );

            // Guarda los datos que se usaran en menus, permisos y filtros.
            $this->session->set_userdata($datos_sesion);

            // Entra directo al panel que corresponda por rol.
            redirect('dashboard');
        } else {
            // Si el usuario no existe o la clave no cuadra, recarga con error.
            $datos['error_msg'] = "El usuario o la contrasena son incorrectos. Por favor, intente de nuevo.";
            $this->load->view('login_vista', $datos);
        }
    }

    private function normalizar_super_admin_global($id_usuario) {
        // El Super Admin es global: no debe pertenecer a ninguna ferreteria.
        $columna = $this->db
            ->query("SHOW COLUMNS FROM usuarios LIKE 'id_empresa'")
            ->row();

        if ($columna && strtoupper($columna->Null) !== 'YES') {
            $this->db->query("ALTER TABLE usuarios MODIFY id_empresa INT(11) NULL");
        }

        $this->db->where('id_usuario', (int) $id_usuario);
        $this->db->where('rol', 'Super Admin');
        $this->db->update('usuarios', ['id_empresa' => NULL]);
    }
}
