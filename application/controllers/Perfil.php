<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perfil extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $this->asegurar_columna_foto();
        $this->asegurar_columna_logo_empresa();
    }

    public function index() {
        // Carga los datos del usuario logueado para mostrarlos en la vista de perfil.
        $data['usuario'] = $this->db
            ->where('id_usuario', $this->session->userdata('id_usuario'))
            ->get('usuarios')
            ->row();

        $data['empresa'] = NULL;

        if ($this->session->userdata('rol') === 'Administrador') {
            $data['empresa'] = $this->db
                ->where('id_empresa', (int) $this->session->userdata('id_empresa'))
                ->get('empresa')
                ->row();
        }

        $this->load->view('perfil_vista', $data);
    }

    public function actualizar_foto() {
        // Sube una imagen nueva y actualiza la sesion para verla sin volver a iniciar.
        $foto = $this->subir_foto();

        if ($foto) {
            $this->db->where('id_usuario', $this->session->userdata('id_usuario'));
            $this->db->update('usuarios', ['foto_perfil' => $foto]);
            $this->session->set_userdata('foto_perfil', $foto);
            $this->session->set_flashdata('mensaje', 'Foto de perfil actualizada.');
        }

        redirect('perfil');
    }

    public function actualizar_logo_empresa() {
        // Solo el administrador de la ferreteria puede cambiar la imagen de su empresa.
        if ($this->session->userdata('rol') !== 'Administrador') {
            redirect('perfil');
        }

        $id_empresa = (int) $this->session->userdata('id_empresa');
        $empresa = $this->db->where('id_empresa', $id_empresa)->get('empresa')->row();
        $logo = $this->subir_logo_empresa();

        if ($logo) {
            $this->db->where('id_empresa', $id_empresa);
            $this->db->update('empresa', ['logo' => $logo]);
            $this->session->set_userdata('empresa_logo', $logo);
            $this->eliminar_archivo_seguro(isset($empresa->logo) ? $empresa->logo : '', 'uploads/empresas');
            $this->session->set_flashdata('mensaje', 'Logo de la empresa actualizado.');
        }

        redirect('perfil');
    }

    private function subir_foto() {
        // Valida tipo, tamano y carpeta de destino de la foto de perfil.
        if (empty($_FILES['foto']['name'])) {
            $this->session->set_flashdata('error', 'Selecciona una imagen.');
            return '';
        }

        $ruta = FCPATH . 'uploads/perfiles/';
        if (!is_dir($ruta)) {
            mkdir($ruta, 0777, TRUE);
        }

        $config['upload_path'] = $ruta;
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 2048;
        $config['file_name'] = 'perfil_' . (int) $this->session->userdata('id_usuario') . '_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('foto')) {
            $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
            return '';
        }

        return 'uploads/perfiles/' . $this->upload->data('file_name');
    }

    private function subir_logo_empresa() {
        // Valida y guarda el logo que se muestra en la barra superior de la empresa.
        if (empty($_FILES['logo']['name'])) {
            $this->session->set_flashdata('error', 'Selecciona un logo para la empresa.');
            return '';
        }

        $ruta = FCPATH . 'uploads/empresas/';
        if (!is_dir($ruta)) {
            mkdir($ruta, 0777, TRUE);
        }

        $config['upload_path'] = $ruta;
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 2048;
        $config['file_name'] = 'empresa_' . (int) $this->session->userdata('id_empresa') . '_' . time();

        $this->load->library('upload');
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('logo')) {
            $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
            return '';
        }

        return 'uploads/empresas/' . $this->upload->data('file_name');
    }

    private function eliminar_archivo_seguro($ruta, $carpeta_relativa) {
        // Borra imagenes viejas solo si estan dentro de la carpeta esperada.
        if (!$ruta) {
            return;
        }

        $archivo = FCPATH . $ruta;
        $carpeta = realpath(FCPATH . $carpeta_relativa);
        $real = realpath($archivo);

        if ($carpeta && $real && strpos($real, $carpeta) === 0 && is_file($real)) {
            unlink($real);
        }
    }

    private function asegurar_columna_foto() {
        // Agrega foto_perfil si la tabla usuarios todavia no tiene esa columna.
        $campo = $this->db
            ->query("SHOW COLUMNS FROM usuarios LIKE 'foto_perfil'")
            ->row();

        if (!$campo) {
            $this->db->query("ALTER TABLE usuarios ADD foto_perfil VARCHAR(255) NULL");
        }
    }

    private function asegurar_columna_logo_empresa() {
        // Algunas bases antiguas no tienen logo aunque la vista ya lo soporte.
        $campo = $this->db
            ->query("SHOW COLUMNS FROM empresa LIKE 'logo'")
            ->row();

        if (!$campo) {
            $this->db->query("ALTER TABLE empresa ADD logo VARCHAR(255) NULL");
        }
    }
}
