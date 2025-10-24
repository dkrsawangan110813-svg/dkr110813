<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->model('Pengurus_model');
        $this->load->model('Galeri_model');
        $this->load->helper('text');
        $this->load->model('Kegiatan_model');
        $this->load->model('Artikel_model');
        $this->load->model('Pengaturan_model');
    }
    
    public function index() {
        $data['pengurus'] = $this->Pengurus_model->get_all(array('is_active' => 1), 'urutan', 'ASC');
        $data['galeri'] = $this->Galeri_model->get_all(array('is_active' => 1), 'id', 'DESC', 6);
        $data['kegiatan'] = $this->Kegiatan_model->get_upcoming_events(3);
        $data['artikel'] = $this->Artikel_model->get_all(array('is_active' => 1), 'created_at', 'DESC', 3);
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/home', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function tentang() {
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/tentang', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function pengurus() {
        $data['pengurus'] = $this->Pengurus_model->get_all(array('is_active' => 1), 'urutan', 'ASC');
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/pengurus', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function galeri() {
        $data['galeri'] = $this->Galeri_model->get_all(array('is_active' => 1));
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/galeri', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function kegiatan() {
        $data['mendatang'] = $this->Kegiatan_model->get_upcoming_events();
        $data['terlaksana'] = $this->Kegiatan_model->get_past_events();
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/kegiatan', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function artikel() {
        $data['artikel'] = $this->Artikel_model->get_all(array('is_active' => 1), 'created_at', 'DESC');
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $data['kegiatan'] = $this->Kegiatan_model->get_upcoming_events(3);
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/artikel', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function detail_artikel($slug) {
        $data['artikel'] = $this->Artikel_model->get_by_slug($slug);
        if (!$data['artikel']) {
            show_404();
        }
        
        // Increment views
        $this->Artikel_model->increment_views($data['artikel']->id);
        
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/detail_artikel', $data);
        $this->load->view('frontend/footer', $data);
    }
    
    public function kontak() {
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/kontak', $data);
        $this->load->view('frontend/footer', $data);
    }
}