<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Galeri_model');
        $this->load->library('upload');
    }
    
    public function index() {
        $data['galeri'] = $this->Galeri_model->get_all();
        
        $view_data = array(
            'title' => 'Manajemen Galeri',
            'page_title' => 'Data Galeri Foto',
            'page_description' => 'Kelola galeri foto kegiatan',
            'breadcrumb' => array(
                array('text' => 'Galeri', 'active' => true)
            ),
            'content' => $this->load->view('admin/galeri/index', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function detail($id) {
        $data['galeri'] = $this->Galeri_model->get_by_id($id);
        $data['fotos'] = $this->Galeri_model->get_fotos_by_galeri($id);
        
        $view_data = array(
            'title' => 'Detail Galeri - ' . $data['galeri']->judul,
            'page_title' => 'Detail Galeri: ' . $data['galeri']->judul,
            'page_description' => 'Lihat detail foto-foto dalam galeri',
            'breadcrumb' => array(
                array('text' => 'Galeri', 'url' => base_url('admin/galeri')),
                array('text' => 'Detail', 'active' => true)
            ),
            'content' => $this->load->view('admin/galeri/detail', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function tambah() {
        if ($this->input->post()) {
            // Validasi
            if (empty($this->input->post('judul'))) {
                $this->session->set_flashdata('error', 'Judul galeri harus diisi');
                redirect('admin/galeri/tambah');
            }
            
            // Handle multiple file upload
            $uploaded_files = array();
            if (!empty($_FILES['foto']['name'][0])) {
                $files = $_FILES['foto'];
                $config['upload_path'] = './uploads/gallery/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['encrypt_name'] = TRUE;
                
                // Create directory if not exists
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, TRUE);
                }
                
                $this->load->library('upload', $config);
                
                // Loop through each file
                for ($i = 0; $i < count($files['name']); $i++) {
                    if (!empty($files['name'][$i])) {
                        $_FILES['file']['name'] = $files['name'][$i];
                        $_FILES['file']['type'] = $files['type'][$i];
                        $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                        $_FILES['file']['error'] = $files['error'][$i];
                        $_FILES['file']['size'] = $files['size'][$i];
                        
                        $this->upload->initialize($config);
                        
                        if ($this->upload->do_upload('file')) {
                            $upload_data = $this->upload->data();
                            $uploaded_files[] = array(
                                'file_name' => $upload_data['file_name'],
                                'file_size' => $upload_data['file_size'],
                                'file_type' => $upload_data['file_type']
                            );
                        } else {
                            $upload_error = $this->upload->display_errors();
                            $this->session->set_flashdata('error', 'Upload gagal: ' . $upload_error);
                            redirect('admin/galeri/tambah');
                        }
                    }
                }
            } else {
                $this->session->set_flashdata('error', 'Pilih minimal 1 foto!');
                redirect('admin/galeri/tambah');
            }
            
            // Simpan data galeri
            $data_galeri = array(
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            $galeri_id = $this->Galeri_model->insert_galeri($data_galeri);
            
            // Simpan setiap foto
            $success_count = 0;
            foreach ($uploaded_files as $file) {
                $data_foto = array(
                    'galeri_id' => $galeri_id,
                    'file_name' => $file['file_name'],
                    'file_path' => 'uploads/gallery/' . $file['file_name'],
                    'file_size' => $file['file_size'],
                    'file_type' => $file['file_type'],
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                if ($this->Galeri_model->insert_foto($data_foto)) {
                    $success_count++;
                }
            }
            
            if ($success_count > 0) {
                $this->session->set_flashdata('success', 'Galeri berhasil dibuat dengan ' . $success_count . ' foto!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan foto ke database');
            }
            
            redirect('admin/galeri');
        }
        
        $view_data = array(
            'title' => 'Upload Galeri Foto',
            'page_title' => 'Buat Galeri Baru',
            'page_description' => 'Upload multiple foto ke galeri baru',
            'breadcrumb' => array(
                array('text' => 'Galeri', 'url' => base_url('admin/galeri')),
                array('text' => 'Buat Baru', 'active' => true)
            ),
            'content' => $this->load->view('admin/galeri/tambah', '', TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function hapus($id) {
        $galeri = $this->Galeri_model->get_by_id($id);
        $fotos = $this->Galeri_model->get_fotos_by_galeri($id);
        
        // Delete all photo files
        foreach ($fotos as $foto) {
            if ($foto->file_name && file_exists('./uploads/gallery/' . $foto->file_name)) {
                unlink('./uploads/gallery/' . $foto->file_name);
            }
        }
        
        if ($this->Galeri_model->delete($id)) {
            $this->session->set_flashdata('success', 'Galeri berhasil dihapus beserta ' . count($fotos) . ' foto');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus galeri');
        }
        redirect('admin/galeri');
    }
    
    public function hapus_foto($id) {
        if ($this->Galeri_model->delete_foto($id)) {
            $this->session->set_flashdata('success', 'Foto berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus foto');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}