<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesOrder extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('SalesOrder_model');
        $this->load->model('Pelanggan_model');
        $this->load->model('Produk_model');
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
            'title'  => 'Sales Order',
            'orders' => $orders,
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('sales_order/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        if ($this->session->userdata('role') == 'manager') {
            redirect('sales_order');
        }

        $data = [
            'title'     => 'Buat Sales Order',
            'pelanggan' => $this->Pelanggan_model->get_all(),
            'produk'    => $this->Produk_model->get_all(),
            'no_order'  => $this->SalesOrder_model->generate_no_order(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('sales_order/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        if ($this->session->userdata('role') == 'manager') {
            redirect('sales_order');
        }

        $data_so = [
            'no_order'     => $this->input->post('no_order'),
            'user_id'      => $this->session->userdata('user_id'),
            'pelanggan_id' => $this->input->post('pelanggan_id'),
            'tanggal'      => $this->input->post('tanggal'),
            'status'       => 'draft',
        ];
        $so_id = $this->SalesOrder_model->insert_so($data_so);

        $produk_ids = $this->input->post('produk_id');
        $jumlahs    = $this->input->post('jumlah');

        foreach ($produk_ids as $i => $pid) {
            if (empty($pid)) continue;
            $produk   = $this->Produk_model->get_by_id($pid);
            $jumlah   = $jumlahs[$i];
            $subtotal = $produk->harga * $jumlah;
            $this->SalesOrder_model->insert_detail([
                'so_id'        => $so_id,
                'produk_id'    => $pid,
                'jumlah'       => $jumlah,
                'harga_satuan' => $produk->harga,
                'subtotal'     => $subtotal,
            ]);
            $this->Produk_model->kurangi_stok($pid, $jumlah);
        }
        $this->SalesOrder_model->update_total($so_id);

        $this->session->set_flashdata('success', 'Sales Order berhasil dibuat!');
        redirect('sales_order');
    }

    public function detail($id) {
        $data = [
            'title'  => 'Detail Sales Order',
            'so'     => $this->SalesOrder_model->get_by_id($id),
            'detail' => $this->SalesOrder_model->get_detail($id),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('sales_order/detail', $data);
        $this->load->view('templates/footer');
    }

    public function update_status($id) {
        $status = $this->input->post('status');
        $this->SalesOrder_model->update_status($id, $status);
        $this->session->set_flashdata('success', 'Status berhasil diubah!');
        redirect('sales_order/detail/' . $id);
    }

    public function laporan($tgl_awal = null, $tgl_akhir = null, $filter = 'periode', $filter_id = null) {
        $this->db->select('so.*, p.nama as nama_pelanggan, u.nama as nama_sales');
        $this->db->from('sales_order so');
        $this->db->join('pelanggan p', 'p.id = so.pelanggan_id');
        $this->db->join('users u', 'u.id = so.user_id');

        if ($tgl_awal)  $this->db->where('so.tanggal >=', $tgl_awal);
        if ($tgl_akhir) $this->db->where('so.tanggal <=', $tgl_akhir);

        // Filter per sales
        if ($filter == 'sales' && $filter_id) {
            $this->db->where('so.user_id', $filter_id);
        }

        // Filter per produk
        if ($filter == 'produk' && $filter_id) {
            $this->db->join('detail_so d', 'd.so_id = so.id');
            $this->db->where('d.produk_id', $filter_id);
            $this->db->group_by('so.id');
        }

        $this->db->order_by('so.tanggal', 'DESC');
        return $this->db->get()->result();
    }
}