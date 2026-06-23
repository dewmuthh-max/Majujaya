<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Sales Order</h1>
    <a href="<?= base_url('index.php/sales_order') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Order</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">No. Order</th>
                        <td><?= $so->no_order ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td><?= date('d/m/Y', strtotime($so->tanggal)) ?></td>
                    </tr>
                    <tr>
                        <th>Pelanggan</th>
                        <td><?= $so->nama_pelanggan ?></td>
                    </tr>
                    <tr>
                        <th>Sales</th>
                        <td><?= $so->nama_sales ?></td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td><strong>Rp <?= number_format($so->total_harga, 0, ',', '.') ?></strong></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php
                            $badges = [
                                'draft'      => 'secondary',
                                'dikirim'    => 'info',
                                'selesai'    => 'success',
                                'dibatalkan' => 'danger'
                            ];
                            ?>
                            <span class="badge badge-<?= $badges[$so->status] ?> p-2">
                                <?= strtoupper($so->status) ?>
                            </span>
                        </td>
                    </tr>
                </table>

                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <hr>
                <form method="post" action="<?= base_url('index.php/sales_order/update_status/'.$so->id) ?>">
                    <div class="form-group">
                        <label>Ubah Status</label>
                        <select name="status" class="form-control">
                            <option value="draft"      <?= $so->status == 'draft'      ? 'selected' : '' ?>>Draft</option>
                            <option value="dikirim"    <?= $so->status == 'dikirim'    ? 'selected' : '' ?>>Dikirim</option>
                            <option value="selesai"    <?= $so->status == 'selesai'    ? 'selected' : '' ?>>Selesai</option>
                            <option value="dibatalkan" <?= $so->status == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Detail Produk</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($detail as $d): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d->kode_produk ?></td>
                        <td><?= $d->nama_produk ?></td>
                        <td>Rp <?= number_format($d->harga_satuan, 0, ',', '.') ?></td>
                        <td><?= $d->jumlah ?></td>
                        <td>Rp <?= number_format($d->subtotal, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="5" class="text-right">TOTAL</th>
                        <th>Rp <?= number_format($so->total_harga, 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>