<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($username, $password) {
        $this->db->where('username', $username);
        $this->db->where('password', MD5($password));
        $query = $this->db->get('users');
        return $query->row();
    }

    public function get_by_role($role) {
        return $this->db->where('role', $role)->get('users')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }
}