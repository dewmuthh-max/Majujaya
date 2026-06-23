<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
        if ($this->session->userdata('role') == 'sales') redirect('dashboard');
        $this->load->model('SalesOrder_model');
        $this->load->model('Produk_model');
        $this->load->model('User_model');
    }

    public function index() {
    $tgl_awal  = $this->input->get('tgl_awal');
    $tgl_akhir = $this->input->get('tgl_akhir');
    $filter    = $this->input->get('filter') ? $this->input->get('filter') : 'periode';

    // Ambil filter_id sesuai jenis filter
    if ($filter == 'sales') {
        $filter_id = $this->input->get('sales_id');
    } elseif ($filter == 'produk') {
        $filter_id = $this->input->get('produk_id');
    } else {
        $filter_id = null;
    }

    $data = [
        'title'       => 'Laporan Penjualan',
        'laporan'     => $this->SalesOrder_model->laporan($tgl_awal, $tgl_akhir, $filter, $filter_id),
        'tgl_awal'    => $tgl_awal,
        'tgl_akhir'   => $tgl_akhir,
        'filter'      => $filter,
        'filter_id'   => $filter_id,
        'list_sales'  => $this->User_model->get_by_role('sales'),
        'list_produk' => $this->Produk_model->get_all(),
    ];
    $this->load->view('templates/header', $data);
    $this->load->view('laporan/index', $data);
    $this->load->view('templates/footer');
}
    public function export_pdf() {
        require_once FCPATH . 'vendor/autoload.php';

        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $filter    = $this->input->get('filter') ? $this->input->get('filter') : 'periode';
        $filter_id = $this->input->get('filter_id');

        // Ambil nama filter
        $filter_nama = '';
        if ($filter == 'sales' && $filter_id) {
            $user = $this->User_model->get_by_id($filter_id);
            $filter_nama = $user ? $user->nama : '';
        } elseif ($filter == 'produk' && $filter_id) {
            $produk = $this->Produk_model->get_by_id($filter_id);
            $filter_nama = $produk ? $produk->nama_produk : '';
        }

        // Ambil data laporan
        $laporan = $this->SalesOrder_model->laporan($tgl_awal, $tgl_akhir, $filter, $filter_id);

        // Tambahkan detail produk ke setiap order
        foreach ($laporan as $l) {
            $l->detail = $this->SalesOrder_model->get_detail($l->id);
        }

        $data = [
            'laporan'     => $laporan,
            'tgl_awal'    => $tgl_awal,
            'tgl_akhir'   => $tgl_akhir,
            'filter'      => $filter,
            'filter_nama' => $filter_nama,
        ];

        $html = $this->load->view('laporan/pdf', $data, TRUE);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan-penjualan.pdf', ['Attachment' => true]);
    }
}