<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $rol = $this->session->userdata('rol');

        if ($rol != 'Administrador' && $rol != 'Cajero') {
            redirect('dashboard');
        }

        $this->load->model('Producto_model');
        $this->load->model('Categoria_model');
    }

    public function index() {
        $data['productos'] = $this->Producto_model->obtenerConCategoria();
        $data['categorias'] = $this->Categoria_model->obtener();
        $data['mensaje'] = $this->session->flashdata('mensaje');
        $data['error'] = $this->session->flashdata('error');

        $this->load->view('productos_vista', $data);
    }

    public function guardar() {
        $this->solo_administrador();

        $data = $this->datos_producto();
        $data['id_categoria'] = $this->resolver_categoria($data['id_empresa'], $data['id_categoria']);
        $error = $this->validar_producto($data);

        if ($error) {
            $this->session->set_flashdata('error', $error);
            redirect('productos');
        }

        $imagen = $this->subir_imagen();

        if ($imagen === FALSE) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('productos');
        }

        if ($imagen) {
            $data['imagen'] = $imagen;
        }

        if ($this->Producto_model->insertar($data)) {
            $this->session->set_flashdata('mensaje', 'Producto agregado correctamente.');
        } else {
            $this->session->set_flashdata('error', 'No se pudo agregar el producto.');
        }

        redirect('productos');
    }

    public function actualizar($id_producto) {
        $this->solo_administrador();

        $producto = $this->Producto_model->obtenerPorId($id_producto);

        if (!$producto) {
            $this->session->set_flashdata('error', 'Producto no encontrado.');
            redirect('productos');
        }

        $data = $this->datos_producto();
        $data['id_categoria'] = $this->resolver_categoria($data['id_empresa'], $data['id_categoria']);
        $error = $this->validar_producto($data);

        if ($error) {
            $this->session->set_flashdata('error', $error);
            redirect('productos');
        }

        $imagen = $this->subir_imagen();

        if ($imagen === FALSE) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('productos');
        }

        if ($imagen) {
            $data['imagen'] = $imagen;
            $this->eliminar_imagen_anterior(isset($producto->imagen) ? $producto->imagen : '');
        }

        if ($this->Producto_model->actualizar($id_producto, $data)) {
            $this->session->set_flashdata('mensaje', 'Producto actualizado correctamente.');
        } else {
            $this->session->set_flashdata('error', 'No se pudo actualizar el producto.');
        }

        redirect('productos');
    }

    public function eliminar($id_producto) {
        $this->solo_administrador();
        $this->db->db_debug = FALSE;

        $producto = $this->Producto_model->obtenerPorId($id_producto);

        if (!$producto) {
            $this->session->set_flashdata('error', 'Producto no encontrado.');
            redirect('productos');
        }

        if ($this->Producto_model->eliminar($id_producto)) {
            $this->eliminar_imagen_anterior(isset($producto->imagen) ? $producto->imagen : '');
            $this->session->set_flashdata('mensaje', 'Producto eliminado correctamente.');
        } else {
            $this->session->set_flashdata('error', 'No se pudo eliminar el producto. Revisa si ya tiene ventas registradas.');
        }

        redirect('productos');
    }

    private function solo_administrador() {
        if ($this->session->userdata('rol') != 'Administrador') {
            $this->session->set_flashdata('error', 'Solo el administrador puede modificar productos y stock.');
            redirect('productos');
            exit;
        }
    }

    private function datos_producto() {
        return [
            'id_empresa' => (int) $this->session->userdata('id_empresa'),
            'id_categoria' => (int) $this->input->post('id_categoria'),
            'nombre' => trim($this->input->post('nombre')),
            'descripcion' => trim($this->input->post('descripcion')),
            'stock' => max(0, (int) $this->input->post('stock')),
            'stock_minimo' => max(0, (int) $this->input->post('stock_minimo')),
            'precio_compra' => max(0, (float) $this->input->post('precio_compra')),
            'precio_venta' => max(0, (float) $this->input->post('precio_venta')),
            'unidad_medida' => trim($this->input->post('unidad_medida')) ?: 'Unidad',
            'proveedor_sugerido' => trim($this->input->post('proveedor_sugerido'))
        ];
    }

    private function resolver_categoria($id_empresa, $id_categoria) {
        $nueva_categoria = trim($this->input->post('nueva_categoria'));

        if ($nueva_categoria === '') {
            return (int) $id_categoria;
        }

        $categoria = $this->db
            ->where('id_empresa', (int) $id_empresa)
            ->where('LOWER(nombre) =', strtolower($nueva_categoria))
            ->get('categorias')
            ->row();

        if ($categoria) {
            return (int) $categoria->id_categoria;
        }

        $ok = $this->db->insert('categorias', [
            'id_empresa' => (int) $id_empresa,
            'nombre' => $nueva_categoria
        ]);

        return $ok ? (int) $this->db->insert_id() : 0;
    }

    private function validar_producto($data) {
        if ($data['id_empresa'] <= 0) {
            return 'Sesion invalida. Inicia sesion nuevamente.';
        }

        if ($data['id_categoria'] <= 0) {
            return 'Selecciona una categoria.';
        }

        $categoria_valida = $this->db
            ->where('id_categoria', $data['id_categoria'])
            ->where('id_empresa', $data['id_empresa'])
            ->count_all_results('categorias') > 0;

        if (!$categoria_valida) {
            return 'La categoria seleccionada no pertenece a esta ferreteria.';
        }

        if ($data['nombre'] === '') {
            return 'El nombre del producto es obligatorio.';
        }

        if ($data['precio_venta'] <= 0) {
            return 'El precio de venta debe ser mayor a cero.';
        }

        return NULL;
    }

    private function subir_imagen() {
        if (empty($_FILES['imagen']['name'])) {
            return NULL;
        }

        $config['upload_path'] = FCPATH . 'uploads/productos/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('imagen')) {
            return FALSE;
        }

        return 'uploads/productos/' . $this->upload->data('file_name');
    }

    private function eliminar_imagen_anterior($ruta) {
        if (!$ruta) {
            return;
        }

        $archivo = FCPATH . $ruta;
        $carpeta = realpath(FCPATH . 'uploads/productos');
        $real = realpath($archivo);

        if ($carpeta && $real && strpos($real, $carpeta) === 0 && is_file($real)) {
            unlink($real);
        }
    }
}
