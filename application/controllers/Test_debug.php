<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test_debug extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function index() {
        echo "<h1>Debug Test Page</h1>";
        
        // Test database
        echo "<h2>Database Test</h2>";
        $tables = $this->db->list_tables();
        echo "Tables: " . implode(', ', $tables) . "<br>";
        
        // Test kegiatan table
        $kegiatan = $this->db->get('kegiatan')->result();
        echo "Kegiatan count: " . count($kegiatan) . "<br>";
        
        // Test artikel table
        $artikel = $this->db->get('artikel')->result();
        echo "Artikel count: " . count($artikel) . "<br>";
        
        // Test upload directories
        echo "<h2>Directory Permissions</h2>";
        $dirs = [
            './uploads/',
            './uploads/kegiatan/',
            './uploads/artikel/',
            './uploads/pengurus/',
            './uploads/gallery/'
        ];
        
        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                if (mkdir($dir, 0755, TRUE)) {
                    echo "✅ Created: $dir<br>";
                } else {
                    echo "❌ Failed to create: $dir<br>";
                }
            } else {
                if (is_writable($dir)) {
                    echo "✅ Writable: $dir<br>";
                } else {
                    echo "❌ Not writable: $dir<br>";
                }
            }
        }
        
        echo '<br><a href="'.base_url('admin/kegiatan/tambah').'">Test Tambah Kegiatan</a> | ';
        echo '<a href="'.base_url('admin/artikel/tambah').'">Test Tambah Artikel</a>';
    }
}