<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends Admin_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengaturan_model');
        $this->load->helper(['form', 'url']);
    }

    public function index()
    {
        $data['pengaturan'] = $this->Pengaturan_model->get_settings();
        $view_data = [
            'title' => 'Pengaturan Website',
            'page_title' => 'Pengaturan',
            'content' => $this->load->view('admin/pengaturan/index', $data, TRUE)
        ];
        $this->load->view('admin/template', $view_data);
    }

    // ✅ Simpan pengaturan umum
    public function update_umum()
    {
        $data = [
            'nama_website' => $this->input->post('nama_website'),
            'deskripsi' => $this->input->post('deskripsi'),
            'visi' => $this->input->post('visi'),
            'misi' => $this->input->post('misi'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Upload logo
        if (!empty($_FILES['logo']['name'])) {
            $config['upload_path'] = './uploads/logo/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;

            if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0755, TRUE);

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('logo')) {
                $upload_data = $this->upload->data();
                $data['logo'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('admin/pengaturan');
            }
        }

        $this->Pengaturan_model->update_pengaturan($data);
        $this->session->set_flashdata('success', 'Informasi umum berhasil diperbarui!');
        redirect('admin/pengaturan');
    }

    // ✅ Simpan pengaturan kontak
    public function update_kontak()
    {
        $data = [
            'email' => $this->input->post('email'),
            'wa' => $this->input->post('wa'),
            'instagram' => $this->input->post('instagram'),
            'facebook' => $this->input->post('facebook'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->Pengaturan_model->update_pengaturan($data);
        $this->session->set_flashdata('success', 'Kontak & sosial media berhasil diperbarui!');
        redirect('admin/pengaturan');
    }
}
