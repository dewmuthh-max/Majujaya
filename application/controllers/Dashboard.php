<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
        $this->load->model(['SalesOrder_model', 'Produk_model', 'Pelanggan_model']);
    }

    public function index() {
        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        if ($role == 'sales') {
            $orders = $this->SalesOrder_model->get_by_sales($user_id);
        } else {
            $orders = $this->SalesOrder_model->get_all();
        }

        $data = [
            'title'         => 'Dashboard',
            'total_order'   => count($orders),
            'total_produk'  => count($this->Produk_model->get_all()),
            'total_pelanggan' => count($this->Pelanggan_model->get_all()),
            'recent_orders' => array_slice($orders, 0, 5),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}