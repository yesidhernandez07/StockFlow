<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index() {
        $ruta_guardada = isset($_COOKIE['stockflow_ruta_real'])
            ? rawurldecode($_COOKIE['stockflow_ruta_real'])
            : '';

        $base_path = parse_url(base_url(), PHP_URL_PATH);
        $base_path = $base_path ?: '/';
        $base_path = rtrim($base_path, '/') . '/';

        // Evita el parpadeo: si la pestana recuerda una pantalla interna,
        // redirige antes de pintar la pagina principal.
        if ($ruta_guardada && strpos($ruta_guardada, $base_path) === 0 && rtrim($ruta_guardada, '/') !== rtrim($base_path, '/')) {
            $ruta_relativa = ltrim(substr($ruta_guardada, strlen($base_path)), '/');

            if ($ruta_relativa !== '' && strpos($ruta_relativa, '..') === FALSE && strpos($ruta_relativa, '//') === FALSE) {
                if (strpos($ruta_relativa, 'ventas/ticket/') === 0) {
                    setcookie('stockflow_ruta_real', '', time() - 3600, $base_path, '', FALSE, FALSE);
                    redirect('ventas');
                }

                redirect($ruta_relativa);
            }
        }

        // Carga la pagina principal publica antes de iniciar sesion.
        $this->load->view('index');
    }
}
