<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Produk</h1>
    <a href="<?= base_url('produk/tambah') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm"></i> Tambah Produk
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>No</th><th>Kode</th><th>Nama Produk</th>
                        <th>Harga</th><th>Stok</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($produk as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p->kode_produk ?></td>
                        <td><?= $p->nama_produk ?></td>
                        <td>Rp <?= number_format($p->harga, 0, ',', '.') ?></td>
                        <td><?= $p->stok ?></td>
                        <td>
                            <a href="<?= base_url('produk/edit/'.$p->id) ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('produk/hapus/'.$p->id) ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus produk ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>