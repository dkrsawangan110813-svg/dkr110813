<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Pengurus_model');
        $this->load->model('Galeri_model');
        $this->load->model('Kegiatan_model');
        $this->load->model('Artikel_model');
    }
    
    public function index() {
        $data['total_pengurus'] = $this->Pengurus_model->count_all(array('is_active' => 1));
        $data['total_galeri'] = $this->Galeri_model->count_all(array('is_active' => 1));
        $data['total_kegiatan'] = $this->Kegiatan_model->count_all(array('is_active' => 1));
        $data['total_artikel'] = $this->Artikel_model->count_all(array('is_active' => 1));
        
        $data['recent_artikel'] = $this->Artikel_model->get_all(array('is_active' => 1), 'created_at', 'DESC', 5);
        $data['upcoming_kegiatan'] = $this->Kegiatan_model->get_upcoming_events(5);
        
        // Data untuk template AdminLTE
        $view_data = array(
            'title' => 'Dashboard Admin',
            'page_title' => 'Dashboard',
            'page_description' => 'Overview sistem DKR Sawangan',
            'breadcrumb' => array(
                array('text' => 'Dashboard', 'active' => true)
            ),
            'content' => $this->load->view('admin/dashboard/content', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
}