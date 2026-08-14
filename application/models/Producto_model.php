<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Producto_model extends CI_Model {

    public function obtener() {
        // Obtiene productos filtrados por la empresa logueada.
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        return $this->db->get('productos')->result();
    }

    public function insertar($data) {
        // Inserta un producto ya validado por el controlador.
        return $this->db->insert('productos', $data);
    }

    public function obtenerPorId($id_producto) {
        // Busca un producto especifico sin salirse de la empresa activa.
        $this->db->where('id_producto', $id_producto);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        return $this->db->get('productos')->row();
    }

    public function actualizar($id_producto, $data) {
        // Actualiza un producto solo si pertenece a la empresa activa.
        $this->db->where('id_producto', $id_producto);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        return $this->db->update('productos', $data);
    }

    public function eliminar($id_producto) {
        // Elimina un producto de la empresa activa.
        $this->db->where('id_producto', $id_producto);
        $this->db->where('id_empresa', $this->session->userdata('id_empresa'));
        return $this->db->delete('productos');
    }

    public function obtenerConCategoria() {
        // Trae productos junto con su categoria, respetando el aislamiento por empresa.
        $this->db->select('productos.*, categorias.nombre AS categoria');
        $this->db->from('productos');
        $this->db->join('categorias', 'categorias.id_categoria = productos.id_categoria AND categorias.id_empresa = productos.id_empresa', 'left');
        $this->db->where('productos.id_empresa', $this->session->userdata('id_empresa'));

        return $this->db->get()->result();
    }
}
