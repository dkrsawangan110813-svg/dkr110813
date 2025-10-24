<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Artikel_model');
        $this->load->library('upload');
    }
    
    public function index() {
        $data['artikel'] = $this->Artikel_model->get_all(array(), 'created_at', 'DESC');
        
        $view_data = array(
            'title' => 'Manajemen Artikel',
            'page_title' => 'Data Artikel & Berita',
            'page_description' => 'Kelola artikel dan berita DKR Sawangan',
            'breadcrumb' => array(
                array('text' => 'Artikel', 'active' => true)
            ),
            'content' => $this->load->view('admin/artikel/index', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function tambah() {
        // Debug: Check if form is submitted
        if ($this->input->post()) {
            echo "DEBUG: Form submitted!<br>";
            echo "Judul: " . $this->input->post('judul') . "<br>";
            echo "Isi: " . substr($this->input->post('isi'), 0, 50) . "...<br>";
            // exit(); // Uncomment untuk debug
            
            // Simple validation
            if (empty($this->input->post('judul'))) {
                $this->session->set_flashdata('error', 'Judul artikel harus diisi');
                redirect('admin/artikel/tambah');
            }
            
            if (empty($this->input->post('isi'))) {
                $this->session->set_flashdata('error', 'Isi artikel harus diisi');
                redirect('admin/artikel/tambah');
            }
            
            // Handle file upload
            $thumbnail = '';
            if (!empty($_FILES['thumbnail']['name'])) {
                $config['upload_path'] = './uploads/artikel/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['encrypt_name'] = TRUE;
                
                // Create directory if not exists
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, TRUE);
                }
                
                $this->upload->initialize($config);
                
                if ($this->upload->do_upload('thumbnail')) {
                    $upload_data = $this->upload->data();
                    $thumbnail = $upload_data['file_name'];
                } else {
                    $upload_error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', 'Upload gagal: ' . $upload_error);
                    redirect('admin/artikel/tambah');
                }
            }
            
            // Create slug
            $slug = $this->Artikel_model->create_slug($this->input->post('judul'));
            
            // Prepare data
            $data = array(
                'judul' => $this->input->post('judul'),
                'slug' => $slug,
                'isi' => $this->input->post('isi'),
                'thumbnail' => $thumbnail,
                'penulis' => $this->session->userdata('nama_lengkap'),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Insert to database
            $result = $this->Artikel_model->insert($data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Artikel berhasil ditambahkan!');
                redirect('admin/artikel');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan artikel. Silakan coba lagi.');
                redirect('admin/artikel/tambah');
            }
        }
        
        $view_data = array(
            'title' => 'Tambah Artikel',
            'page_title' => 'Tulis Artikel Baru',
            'page_description' => 'Tambah artikel baru',
            'breadcrumb' => array(
                array('text' => 'Artikel', 'url' => base_url('admin/artikel')),
                array('text' => 'Tambah', 'active' => true)
            ),
            'content' => $this->load->view('admin/artikel/tambah', '', TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function edit($id) {
        $data['artikel'] = $this->Artikel_model->get_by_id($id);
        
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/artikel/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            
            $this->upload->initialize($config);
            
            $thumbnail = $data['artikel']->thumbnail;
            if ($this->upload->do_upload('thumbnail')) {
                // Hapus thumbnail lama jika ada
                if ($thumbnail && file_exists('./uploads/artikel/' . $thumbnail)) {
                    unlink('./uploads/artikel/' . $thumbnail);
                }
                $upload_data = $this->upload->data();
                $thumbnail = $upload_data['file_name'];
            }
            
            $slug = $data['artikel']->slug;
            if ($this->input->post('judul') != $data['artikel']->judul) {
                $slug = $this->Artikel_model->create_slug($this->input->post('judul'));
            }
            
            $update_data = array(
                'judul' => $this->input->post('judul'),
                'slug' => $slug,
                'isi' => $this->input->post('isi'),
                'thumbnail' => $thumbnail,
                'penulis' => $this->session->userdata('nama_lengkap')
            );
            
            if ($this->Artikel_model->update($id, $update_data)) {
                $this->session->set_flashdata('success', 'Artikel berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate artikel');
            }
            redirect('admin/artikel');
        }
        
        $view_data = array(
            'title' => 'Edit Artikel',
            'page_title' => 'Edit Artikel',
            'page_description' => 'Edit data artikel',
            'breadcrumb' => array(
                array('text' => 'Artikel', 'url' => base_url('admin/artikel')),
                array('text' => 'Edit', 'active' => true)
            ),
            'content' => $this->load->view('admin/artikel/edit', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }

    public function upload_image() {
    // Check if file is uploaded
    if (!empty($_FILES['upload']['name'])) {
        $config['upload_path'] = './uploads/artikel/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|bmp';
        $config['max_size'] = 2048; // 2MB
        $config['encrypt_name'] = TRUE;
        
        // Create directory if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, TRUE);
        }
        
        $this->upload->initialize($config);
        
        if ($this->upload->do_upload('upload')) {
            $upload_data = $this->upload->data();
            $url = base_url('uploads/artikel/' . $upload_data['file_name']);
            
            // CKEditor response
            $funcNum = $_GET['CKEditorFuncNum'];
            echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', 'Gambar berhasil diupload');</script>";
        } else {
            $error = $this->upload->display_errors();
            $funcNum = $_GET['CKEditorFuncNum'];
            echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($funcNum, '', '$error');</script>";
        }
    }
}
    
    public function hapus($id) {
        $artikel = $this->Artikel_model->get_by_id($id);
        
        if ($artikel->thumbnail && file_exists('./uploads/artikel/' . $artikel->thumbnail)) {
            unlink('./uploads/artikel/' . $artikel->thumbnail);
        }
        
        if ($this->Artikel_model->delete($id)) {
            $this->session->set_flashdata('success', 'Artikel berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus artikel');
        }
        redirect('admin/artikel');
    }
    
    public function toggle_status($id) {
        $artikel = $this->Artikel_model->get_by_id($id);
        $new_status = $artikel->is_active ? 0 : 1;
        
        if ($this->Artikel_model->update($id, array('is_active' => $new_status))) {
            $status_text = $new_status ? 'diaktifkan' : 'dinonaktifkan';
            $this->session->set_flashdata('success', "Artikel berhasil $status_text");
        } else {
            $this->session->set_flashdata('error', 'Gagal mengubah status artikel');
        }
        redirect('admin/artikel');
    }
}