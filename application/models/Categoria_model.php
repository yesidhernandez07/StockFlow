<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categoria_model extends CI_Model {

    public function obtener() {
        // Devuelve solo categorias de la empresa logueada.
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        return $this->db->get('categorias')->result();
    }
}
