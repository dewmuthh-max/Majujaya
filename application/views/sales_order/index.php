<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Sales Order</h1>
    <?php if ($this->session->userdata('role') != 'manager'): ?>
    <a href="<?= base_url('sales_order/tambah') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm"></i> Buat Order Baru
    </a>
    <?php endif; ?>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable">
                <thead class="thead-light">
                    <tr>
                        <th>No</th><th>No Order</th><th>Pelanggan</th><th>Sales</th>
                        <th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($orders as $o): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= $o->no_order ?></strong></td>
                        <td><?= $o->nama_pelanggan ?></td>
                        <td><?= $o->nama_sales ?></td>
                        <td><?= date('d/m/Y', strtotime($o->tanggal)) ?></td>
                        <td>Rp <?= number_format($o->total_harga, 0, ',', '.') ?></td>
                        <td>
                            <?php $badges = ['draft'=>'secondary','dikirim'=>'info','selesai'=>'success','dibatalkan'=>'danger']; ?>
                            <span class="badge badge-<?= $badges[$o->status] ?>">
                                <?= strtoupper($o->status) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('sales_order/detail/'.$o->id) ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>