<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');
    }
}

class Admin_Controller extends MY_Controller {
    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        $user_role = $this->session->userdata('role');
        $current_controller = $this->router->fetch_class();
        
        // Check role permissions
        if (!$this->check_permission($user_role, $current_controller)) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }
    }
    
    private function check_permission($role, $controller) {
        $permissions = [
            'superadmin' => ['*'],
            'admin' => ['dashboard', 'pengurus', 'galeri', 'kegiatan', 'artikel', 'pengaturan'],
            'admin-media' => ['dashboard', 'galeri', 'kegiatan'],
            'admin-article' => ['dashboard', 'artikel'],
            'viewer' => ['dashboard']
        ];
        
        if ($role == 'superadmin') return true;
        if (in_array($controller, $permissions[$role]) || in_array('*', $permissions[$role])) {
            return true;
        }
        return false;
    }
}