<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengurus extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Pengurus_model');
        $this->load->library('upload');
    }
    
    public function index() {
        $data['pengurus'] = $this->Pengurus_model->get_all(array(), 'urutan', 'ASC');
        
        $view_data = array(
            'title' => 'Manajemen Pengurus',
            'page_title' => 'Data Pengurus',
            'page_description' => 'Kelola data pengurus DKR Sawangan',
            'breadcrumb' => array(
                array('text' => 'Pengurus', 'active' => true)
            ),
            'content' => $this->load->view('admin/pengurus/index', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function tambah() {
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/pengurus/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            
            $this->upload->initialize($config);
            
            $foto = '';
            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $foto = $upload_data['file_name'];
            }
            
            $data = array(
                'nama' => $this->input->post('nama'),
                'jabatan' => $this->input->post('jabatan'),
                'bidang' => $this->input->post('bidang'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'bio' => $this->input->post('bio'),
                'urutan' => $this->input->post('urutan'),
                'foto' => $foto
            );
            
            if ($this->Pengurus_model->insert($data)) {
                $this->session->set_flashdata('success', 'Data pengurus berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data pengurus');
            }
            redirect('admin/pengurus');
        }
        
        $view_data = array(
            'title' => 'Tambah Pengurus',
            'page_title' => 'Tambah Data Pengurus',
            'page_description' => 'Tambah data pengurus baru',
            'breadcrumb' => array(
                array('text' => 'Pengurus', 'url' => base_url('admin/pengurus')),
                array('text' => 'Tambah', 'active' => true)
            ),
            'content' => $this->load->view('admin/pengurus/tambah', '', TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function edit($id) {
        $data['pengurus'] = $this->Pengurus_model->get_by_id($id);
        
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/pengurus/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            
            $this->upload->initialize($config);
            
            $foto = $data['pengurus']->foto;
            if ($this->upload->do_upload('foto')) {
                // Hapus foto lama jika ada
                if ($foto && file_exists('./uploads/pengurus/' . $foto)) {
                    unlink('./uploads/pengurus/' . $foto);
                }
                $upload_data = $this->upload->data();
                $foto = $upload_data['file_name'];
            }
            
            $update_data = array(
                'nama' => $this->input->post('nama'),
                'jabatan' => $this->input->post('jabatan'),
                'bidang' => $this->input->post('bidang'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'bio' => $this->input->post('bio'),
                'urutan' => $this->input->post('urutan'),
                'foto' => $foto
            );
            
            if ($this->Pengurus_model->update($id, $update_data)) {
                $this->session->set_flashdata('success', 'Data pengurus berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data pengurus');
            }
            redirect('admin/pengurus');
        }
        
        $view_data = array(
            'title' => 'Edit Pengurus',
            'page_title' => 'Edit Data Pengurus',
            'page_description' => 'Edit data pengurus',
            'breadcrumb' => array(
                array('text' => 'Pengurus', 'url' => base_url('admin/pengurus')),
                array('text' => 'Edit', 'active' => true)
            ),
            'content' => $this->load->view('admin/pengurus/edit', $data, TRUE)
        );
        
        $this->load->view('admin/template', $view_data);
    }
    
    public function hapus($id) {
        $pengurus = $this->Pengurus_model->get_by_id($id);
        
        if ($pengurus->foto && file_exists('./uploads/pengurus/' . $pengurus->foto)) {
            unlink('./uploads/pengurus/' . $pengurus->foto);
        }
        
        if ($this->Pengurus_model->delete($id)) {
            $this->session->set_flashdata('success', 'Data pengurus berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data pengurus');
        }
        redirect('admin/pengurus');
    }
}