<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan_model extends MY_Model {

    protected $table = 'pengaturan';

    // Ambil data pengaturan (selalu id = 1)
    public function get_settings() {
        $query = $this->db->get_where($this->table, ['id' => 1])->row();

        if (!$query) {
            // fallback default jika belum ada data
            return (object)[
                'nama_website' => 'DKR Sawangan',
                'deskripsi'    => 'Website Resmi Dewan Kerja Ranting Sawangan',
                'logo'         => 'default-logo.png',
                'email'        => 'info@dkr-sawangan.id',
                'wa'           => '#',
                'instagram'    => '#',
                'facebook'     => '#'
            ];
        }

        return $query;
    }

    // Update pengaturan umum & kontak
    public function update_pengaturan($data) {
        return $this->db->update($this->table, $data, ['id' => 1]);
    }
}
