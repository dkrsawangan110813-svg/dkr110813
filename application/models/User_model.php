<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends MY_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'users';
    }
    
    public function login($username, $password) {
        $user = $this->db->get_where($this->table, array('username' => $username, 'is_active' => 1))->row();
        
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }
    
    public function update_last_login($user_id) {
        $this->db->where('id', $user_id);
        $this->db->update($this->table, array('last_login' => date('Y-m-d H:i:s')));
    }
}