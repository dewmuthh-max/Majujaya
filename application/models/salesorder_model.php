<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesOrder_model extends CI_Model {

    // Ambil semua SO (untuk admin/manager)
    public function get_all() {
        $this->db->select('so.*, p.nama as nama_pelanggan, u.nama as nama_sales');
        $this->db->from('sales_order so');
        $this->db->join('pelanggan p', 'p.id = so.pelanggan_id');
        $this->db->join('users u', 'u.id = so.user_id');
        $this->db->order_by('so.id', 'DESC');
        return $this->db->get()->result();
    }

    // Ambil SO milik sales tertentu
    public function get_by_sales($user_id) {
        $this->db->select('so.*, p.nama as nama_pelanggan, u.nama as nama_sales');
        $this->db->from('sales_order so');
        $this->db->join('pelanggan p', 'p.id = so.pelanggan_id');
        $this->db->join('users u', 'u.id = so.user_id');
        $this->db->where('so.user_id', $user_id);
        $this->db->order_by('so.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('so.*, p.nama as nama_pelanggan, u.nama as nama_sales');
        $this->db->from('sales_order so');
        $this->db->join('pelanggan p', 'p.id = so.pelanggan_id');
        $this->db->join('users u', 'u.id = so.user_id');
        $this->db->where('so.id', $id);
        return $this->db->get()->row();
    }

    public function get_detail($so_id) {
        $this->db->select('d.*, pr.nama_produk, pr.kode_produk');
        $this->db->from('detail_so d');
        $this->db->join('produk pr', 'pr.id = d.produk_id');
        $this->db->where('d.so_id', $so_id);
        return $this->db->get()->result();
    }

    public function generate_no_order() {
        $prefix = 'SO-' . date('Ymd') . '-';
        $this->db->like('no_order', $prefix, 'after');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get('sales_order')->row();
        if ($last) {
            $last_num = intval(substr($last->no_order, -3)) + 1;
        } else {
            $last_num = 1;
        }
        return $prefix . str_pad($last_num, 3, '0', STR_PAD_LEFT);
    }

    public function insert_so($data) {
        $this->db->insert('sales_order', $data);
        return $this->db->insert_id();
    }

    public function insert_detail($data) {
        return $this->db->insert('detail_so', $data);
    }

    public function update_total($so_id) {
        $this->db->select_sum('subtotal', 'total');
        $this->db->where('so_id', $so_id);
        $total = $this->db->get('detail_so')->row()->total;
        $this->db->where('id', $so_id);
        $this->db->update('sales_order', ['total_harga' => $total]);
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('sales_order', ['status' => $status]);
    }

    // Laporan per periode
    public function laporan($tgl_awal = null, $tgl_akhir = null, $filter = 'periode', $filter_id = null) {
        $this->db->select('so.*, p.nama as nama_pelanggan, u.nama as nama_sales');
        $this->db->from('sales_order so');
        $this->db->join('pelanggan p', 'p.id = so.pelanggan_id');
        $this->db->join('users u', 'u.id = so.user_id');

        if ($tgl_awal)  $this->db->where('so.tanggal >=', $tgl_awal);
        if ($tgl_akhir) $this->db->where('so.tanggal <=', $tgl_akhir);

        if ($filter == 'sales' && $filter_id)  $this->db->where('so.user_id', $filter_id);
        if ($filter == 'produk' && $filter_id) {
            $this->db->join('detail_so d', 'd.so_id = so.id');
            $this->db->where('d.produk_id', $filter_id);
        }

        $this->db->order_by('so.tanggal', 'DESC');
        return $this->db->get()->result();
    }
}