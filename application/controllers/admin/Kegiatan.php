<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kegiatan extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Kegiatan_model');
        $this->load->library('upload');
        // HAPUS: $this->load->library('form_validation');
    }
    
public function index() {

    $data['mendatang'] = $this->Kegiatan_model->get_upcoming_events();
    $data['terlaksana'] = $this->Kegiatan_model->get_past_events();
    $data['title'] = 'Kegiatan';

    $view_data = array(
        'title' => 'Manajemen Kegiatan',
        'page_title' => 'Data Kegiatan & Agenda',
        'page_description' => 'Kelola kegiatan dan agenda DKR Sawangan',
        'breadcrumb' => array(
            array('text' => 'Kegiatan', 'active' => true)
        ),
        'content' => $this->load->view('admin/kegiatan/index', $data, TRUE) 
    );
    $this->load->view('admin/template', $view_data);
}
    
    public function tambah() {
        if ($this->input->post()) {
            // Manual validation tanpa form_validation library
            $errors = [];
            
            if (empty($this->input->post('nama_kegiatan'))) {
                $errors[] = 'Nama kegiatan harus diisi';
            } elseif (strlen($this->input->post('nama_kegiatan')) < 5) {
                $errors[] = 'Nama kegiatan minimal 5 karakter';
            }
            
            if (empty($this->input->post('tanggal'))) {
                $errors[] = 'Tanggal kegiatan harus diisi';
            }
            
            if (empty($errors)) {
                $config['upload_path'] = './uploads/kegiatan/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['encrypt_name'] = TRUE;
                
                // Create directory if not exists
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, TRUE);
                }
                
                $this->upload->initialize($config);
                
                $foto = '';
                if (!empty($_FILES['foto']['name'])) {
                    if ($this->upload->do_upload('foto')) {
                        $upload_data = $this->upload->data();
                        $foto = $upload_data['file_name'];
                    } else {
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                        redirect('admin/kegiatan/tambah');
                    }
                }
                
                $slug = $this->Kegiatan_model->create_slug($this->input->post('nama_kegiatan'));
                
                $data = array(
                    'nama_kegiatan' => $this->input->post('nama_kegiatan'),
                    'slug' => $slug,
                    'tanggal' => $this->input->post('tanggal'),
                    'lokasi' => $this->input->post('lokasi'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'foto' => $foto,
                    'is_active' => 1
                );
                
                if ($this->Kegiatan_model->insert($data)) {
                    $this->session->set_flashdata('success', 'Kegiatan berhasil ditambahkan');
                    redirect('admin/kegiatan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan kegiatan');
                }
            } else {
                $this->session->set_flashdata('error', implode('<br>', $errors));
            }
        }
        
        $view_data = array(
            'title' => 'Tambah Kegiatan',
            'page_title' => 'Tambah Kegiatan Baru',
            'page_description' => 'Tambah data kegiatan baru',
            'breadcrumb' => array(
                array('text' => 'Kegiatan', 'url' => base_url('admin/kegiatan')),
                array('text' => 'Tambah', 'active' => true)
            ),
            'content' => $this->load->view('admin/kegiatan/tambah', '', TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function edit($id) {
        $data['kegiatan'] = $this->Kegiatan_model->get_by_id($id);
        
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/kegiatan/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            
            $this->upload->initialize($config);
            
            $foto = $data['kegiatan']->foto;
            if ($this->upload->do_upload('foto')) {
                // Hapus foto lama jika ada
                if ($foto && file_exists('./uploads/kegiatan/' . $foto)) {
                    unlink('./uploads/kegiatan/' . $foto);
                }
                $upload_data = $this->upload->data();
                $foto = $upload_data['file_name'];
            }
            
            $slug = $data['kegiatan']->slug;
            if ($this->input->post('nama_kegiatan') != $data['kegiatan']->nama_kegiatan) {
                $slug = $this->Kegiatan_model->create_slug($this->input->post('nama_kegiatan'));
            }
            
            $update_data = array(
                'nama_kegiatan' => $this->input->post('nama_kegiatan'),
                'slug' => $slug,
                'tanggal' => $this->input->post('tanggal'),
                'lokasi' => $this->input->post('lokasi'),
                'deskripsi' => $this->input->post('deskripsi'),
                'foto' => $foto
            );
            
            if ($this->Kegiatan_model->update($id, $update_data)) {
                $this->session->set_flashdata('success', 'Kegiatan berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate kegiatan');
            }
            redirect('admin/kegiatan');
        }
        
        $view_data = array(
            'title' => 'Edit Kegiatan',
            'page_title' => 'Edit Data Kegiatan',
            'page_description' => 'Edit data kegiatan',
            'breadcrumb' => array(
                array('text' => 'Kegiatan', 'url' => base_url('admin/kegiatan')),
                array('text' => 'Edit', 'active' => true)
            ),
            'content' => $this->load->view('admin/kegiatan/edit', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function hapus($id) {
        $kegiatan = $this->Kegiatan_model->get_by_id($id);
        
        if ($kegiatan->foto && file_exists('./uploads/kegiatan/' . $kegiatan->foto)) {
            unlink('./uploads/kegiatan/' . $kegiatan->foto);
        }
        
        if ($this->Kegiatan_model->delete($id)) {
            $this->session->set_flashdata('success', 'Kegiatan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus kegiatan');
        }
        redirect('admin/kegiatan');
    }
}