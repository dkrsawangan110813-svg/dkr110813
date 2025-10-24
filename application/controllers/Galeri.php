<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Galeri_model');
        $this->load->model('Pengaturan_model');
        
    }
    
    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $data['galeri'] = $this->Galeri_model->get_all_galeri();

        // Fallback jika model get_all_galeri() tidak mengembalikan foto_count
        if (empty($data['galeri'])) {
            $data['galeri'] = $this->Galeri_model->get_all(array(), 'created_at', 'DESC');
            foreach ($data['galeri'] as &$item) {
                $fotos = $this->Galeri_model->get_fotos_by_galeri($item->id);
                $item->foto_count = count($fotos);
            }
        }

        // Load tampilan frontend
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/galeri', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function detail($id) {
        // Ambil detail galeri dan foto-fotonya
        $data['galeri'] = $this->Galeri_model->get_galeri_by_id($id);
        $data['fotos']  = $this->Galeri_model->get_fotos_by_galeri($id);
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();

        if (!$data['galeri']) {
            show_404();
        }

        // Load view detail galeri
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/galeri_detail', $data);
        $this->load->view('frontend/footer', $data);
    }
}
