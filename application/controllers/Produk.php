<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
        // Hanya admin
        if ($this->session->userdata('role') != 'admin') redirect('dashboard');
        $this->load->model('Produk_model');
    }

    public function index() {
        $data = [
            'title'   => 'Data Produk',
            'produk'  => $this->Produk_model->get_all(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $data = ['title' => 'Tambah Produk', 'edit' => false, 'produk' => null];
        $this->load->view('templates/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        $data = [
            'kode_produk'  => $this->input->post('kode_produk'),
            'nama_produk'  => $this->input->post('nama_produk'),
            'harga'        => $this->input->post('harga'),
            'stok'         => $this->input->post('stok'),
        ];
        $this->Produk_model->insert($data);
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan!');
        redirect('produk');
    }

    public function edit($id) {
        $data = [
            'title'  => 'Edit Produk',
            'edit'   => true,
            'produk' => $this->Produk_model->get_by_id($id),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id) {
        $data = [
            'kode_produk'  => $this->input->post('kode_produk'),
            'nama_produk'  => $this->input->post('nama_produk'),
            'harga'        => $this->input->post('harga'),
            'stok'         => $this->input->post('stok'),
        ];
        $this->Produk_model->update($id, $data);
        $this->session->set_flashdata('success', 'Produk berhasil diupdate!');
        redirect('produk');
    }

    public function hapus($id) {
        $this->Produk_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus!');
        redirect('produk');
    }
}