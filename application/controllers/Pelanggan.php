<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        if ($this->session->userdata('role') != 'admin') {
            redirect('index.php/dashboard');
        }
        $this->load->model('Pelanggan_model');
    }

    public function index() {
        $data = [
            'title'     => 'Data Pelanggan',
            'pelanggan' => $this->Pelanggan_model->get_all(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('pelanggan/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $data = [
            'title'     => 'Tambah Pelanggan',
            'edit'      => false,
            'pelanggan' => null,
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('pelanggan/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        $data = [
            'nama'     => $this->input->post('nama'),
            'alamat'   => $this->input->post('alamat'),
            'telepon'  => $this->input->post('telepon'),
        ];
        $this->Pelanggan_model->insert($data);
        $this->session->set_flashdata('success', 'Pelanggan berhasil ditambahkan!');
        redirect('index.php/pelanggan');
    }

    public function edit($id) {
        $data = [
            'title'     => 'Edit Pelanggan',
            'edit'      => true,
            'pelanggan' => $this->Pelanggan_model->get_by_id($id),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('pelanggan/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id) {
        $data = [
            'nama'    => $this->input->post('nama'),
            'alamat'  => $this->input->post('alamat'),
            'telepon' => $this->input->post('telepon'),
        ];
        $this->Pelanggan_model->update($id, $data);
        $this->session->set_flashdata('success', 'Pelanggan berhasil diupdate!');
        redirect('index.php/pelanggan');
    }

    public function hapus($id) {
        $this->Pelanggan_model->delete($id);
        $this->session->set_flashdata('success', 'Pelanggan berhasil dihapus!');
        redirect('index.php/pelanggan');
    }
}