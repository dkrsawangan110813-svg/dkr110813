<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_model extends MY_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'artikel';
    }
    
    public function get_by_slug($slug) {
        return $this->db->get_where($this->table, array('slug' => $slug, 'is_active' => 1))->row();
    }
    
    public function create_slug($judul) {
        $slug = url_title($judul, 'dash', TRUE);
        
        // Check if slug exists
        $this->db->where('slug', $slug);
        $count = $this->db->count_all_results($this->table);
        
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        return $slug;
    }
    
    public function increment_views($id) {
        $this->db->set('views', 'views+1', FALSE);
        $this->db->where('id', $id);
        return $this->db->update($this->table);
    }
    
    public function get_popular($limit = 5) {
        $this->db->where('is_active', 1);
        $this->db->order_by('views', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result();
    }
    
    // Override insert method to handle created_at
    public function insert($data) {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        return parent::insert($data);
    }
}