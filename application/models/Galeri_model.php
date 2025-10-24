<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri_model extends MY_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'galeri';
    }

    // =====================================================
    // ✅ Ambil semua galeri (untuk admin & frontend)
    // =====================================================
    public function get_all_galeri() {
        // Ambil semua galeri
        $this->db->select('g.*');
        $this->db->from('galeri g');
        $this->db->order_by('g.created_at', 'DESC');
        $galeri = $this->db->get()->result();

        // Tambahkan foto_count dan auto-thumbnail jika kosong
        foreach ($galeri as &$item) {
            // Hitung jumlah foto
            $this->db->where('galeri_id', $item->id);
            $this->db->from('galeri_fotos');
            $item->foto_count = $this->db->count_all_results();

            // Jika thumbnail kosong, ambil foto pertama
            if (empty($item->thumbnail) && $item->foto_count > 0) {
                $this->db->select('file_name');
                $this->db->where('galeri_id', $item->id);
                $this->db->order_by('id', 'ASC');
                $this->db->limit(1);
                $first_foto = $this->db->get('galeri_fotos')->row();

                if ($first_foto) {
                    $this->db->where('id', $item->id);
                    $this->db->update('galeri', ['thumbnail' => $first_foto->file_name]);
                    $item->thumbnail = $first_foto->file_name;
                }
            }
        }

        return $galeri;
    }

    // =====================================================
    // ✅ Alternatif query cepat untuk frontend
    // =====================================================
    public function get_all_galeri_frontend() {
        $this->db->select('g.*, 
            (SELECT COUNT(*) FROM galeri_fotos gf WHERE gf.galeri_id = g.id) as foto_count');
        $this->db->from('galeri g');
        $this->db->order_by('g.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // =====================================================
    // ✅ Override get_all bawaan MY_Model
    // =====================================================
    public function get_all($where = [], $order_by = 'created_at', $order_type = 'DESC', $limit = NULL) {
        if (!empty($where)) {
            return parent::get_all($where, $order_by, $order_type, $limit);
        }
        return $this->get_all_galeri();
    }

    // =====================================================
    // ✅ Get semua foto berdasarkan galeri
    // =====================================================
    public function get_fotos_by_galeri($galeri_id) {
        return $this->db->get_where('galeri_fotos', ['galeri_id' => $galeri_id])->result();
    }

    // =====================================================
    // ✅ Insert data galeri baru
    // =====================================================
    public function insert_galeri($data) {
        $this->db->insert('galeri', $data);
        return $this->db->insert_id();
    }

    // =====================================================
    // ✅ Insert foto baru
    // =====================================================
    public function insert_foto($data) {
        return $this->db->insert('galeri_fotos', $data);
    }

    // =====================================================
    // ✅ Hapus galeri & semua foto terkait
    // =====================================================
    public function delete_galeri($id) {
        // Hapus semua foto
        $this->db->where('galeri_id', $id);
        $this->db->delete('galeri_fotos');
        // Hapus galeri
        return $this->db->delete('galeri', ['id' => $id]);
    }

    // =====================================================
    // ✅ Hapus satu foto (dan file fisik)
    // =====================================================
    public function delete_foto($id) {
        $foto = $this->db->get_where('galeri_fotos', ['id' => $id])->row();
        if ($foto && file_exists('./uploads/gallery/' . $foto->file_name)) {
            unlink('./uploads/gallery/' . $foto->file_name);
        }
        return $this->db->delete('galeri_fotos', ['id' => $id]);
    }

    // =====================================================
    // ✅ Get detail galeri by ID
    // =====================================================
    public function get_galeri_by_id($id) {
        return $this->db->get_where('galeri', ['id' => $id])->row();
    }

    // =====================================================
    // ✅ Get satu foto berdasarkan ID
    // =====================================================
    public function get_foto_by_id($foto_id) {
        return $this->db->get_where('galeri_fotos', ['id' => $foto_id])->row();
    }

    // =====================================================
    // ✅ Update galeri
    // =====================================================
    public function update_galeri($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('galeri', $data);
    }

    // =====================================================
    // ✅ Ambil foto pertama (untuk thumbnail otomatis)
    // =====================================================
    public function get_first_foto($galeri_id) {
        $this->db->select('file_name');
        $this->db->where('galeri_id', $galeri_id);
        $this->db->order_by('id', 'ASC');
        $this->db->limit(1);
        return $this->db->get('galeri_fotos')->row();
    }
}
