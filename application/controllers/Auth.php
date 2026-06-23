<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        redirect('index.php/auth/login');
    }

    public function login() {
        // Kalau sudah login, langsung ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('index.php/dashboard');
        }

        // Proses form login
        if ($this->input->post('submit')) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->login($username, $password);

            if ($user) {
                // Login berhasil, simpan session
                $this->session->set_userdata([
                    'logged_in' => TRUE,
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'nama'      => $user->nama,
                    'role'      => $user->role,
                ]);
                redirect('index.php/dashboard');
            } else {
                // Login gagal
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('index.php/auth/login');
            }
        }

        // Tampilkan halaman login
        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('index.php/auth/login');
    }
}