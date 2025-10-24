<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kegiatan_model extends MY_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'kegiatan';
    }
    
    public function get_upcoming_events($limit = NULL) {
        date_default_timezone_set('Asia/Jakarta');
        $this->db->where('tanggal >=', date('Y-m-d H:i:s'));
        $this->db->where('is_active', 1);
        $this->db->order_by('tanggal', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get($this->table)->result();
    }
    
    public function get_past_events($limit = NULL) {
        date_default_timezone_set('Asia/Jakarta');
        $this->db->where('tanggal <', date('Y-m-d H:i:s'));
        $this->db->where('is_active', 1);
        $this->db->order_by('tanggal', 'DESC');
         if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get($this->table)->result();
    }
    
    public function create_slug($judul) {
        $slug = url_title($judul, 'dash', TRUE);
        $this->db->like('slug', $slug);
        $count = $this->db->count_all_results($this->table);
        
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        return $slug;
    }
}