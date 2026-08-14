<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function login($usuario) {
        // Busca el usuario y trae datos de la empresa para crear la sesion.
        $this->db->select('usuarios.*, empresa.nombre AS empresa_nombre, empresa.nit AS empresa_nit, empresa.logo AS empresa_logo');
        $this->db->from('usuarios');
        $this->db->join('empresa', 'empresa.id_empresa = usuarios.id_empresa', 'left');
        $this->db->where('usuarios.usuario', $usuario);
        $resultado = $this->db->get();

        if ($resultado->num_rows() > 0) {
            // Retorna una sola fila con usuario, rol, empresa y foto.
            return $resultado->row();
        }

        // FALSE indica credenciales no encontradas.
        return false;
    }
}
