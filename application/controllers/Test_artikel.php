<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test_artikel extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Artikel_model');
    }
    
    public function index() {
        echo "<h1>Test Artikel Debug</h1>";
        
        // Test database connection
        echo "<h2>Database Test</h2>";
        $artikel_count = $this->Artikel_model->count_all();
        echo "Total Artikel: " . $artikel_count . "<br>";
        
        // Test form submission
        echo '<form method="POST" action="'.base_url('test_artikel/tambah').'">';
        echo '<input type="text" name="judul" placeholder="Judul" required><br>';
        echo '<textarea name="isi" placeholder="Isi" required></textarea><br>';
        echo '<button type="submit">Test Tambah</button>';
        echo '</form>';
    }
    
    public function tambah() {
        echo "<h1>Form Submitted!</h1>";
        echo "<pre>";
        print_r($this->input->post());
        echo "</pre>";
        
        // Test insert manual
        $data = array(
            'judul' => $this->input->post('judul'),
            'slug' => 'test-slug-' . time(),
            'isi' => $this->input->post('isi'),
            'penulis' => 'Test User',
            'is_active' => 1
        );
        
        $result = $this->Artikel_model->insert($data);
        echo "Insert Result: " . ($result ? "SUCCESS" : "FAILED") . "<br>";
        echo "Insert ID: " . $result . "<br>";
        
        echo '<a href="'.base_url('test_artikel').'">Back</a>';
    }
}