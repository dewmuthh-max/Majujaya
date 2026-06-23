<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Laporan Penjualan</h1>
    <a href="<?= base_url('laporan/export_pdf') ?>?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>&filter=<?= $filter ?>&filter_id=<?= $filter_id ?>" 
       class="btn btn-danger btn-sm shadow-sm">
        <i class="fas fa-file-pdf"></i> Ekspor PDF
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('laporan') ?>">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Jenis Laporan</label>
                        <select name="filter" class="form-control" id="filter-type">
                            <option value="periode" <?= $filter == 'periode' ? 'selected' : '' ?>>Per Periode</option>
                            <option value="sales"   <?= $filter == 'sales'   ? 'selected' : '' ?>>Per Sales</option>
                            <option value="produk"  <?= $filter == 'produk'  ? 'selected' : '' ?>>Per Produk</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Tanggal Awal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
                    </div>
                </div>
                <!-- Filter per Sales -->
<div class="col-md-3" id="filter-sales" style="display:none">
    <div class="form-group">
        <label>Pilih Sales</label>
        <select name="sales_id" class="form-control">
            <option value="">-- Semua Sales --</option>
            <?php foreach ($list_sales as $s): ?>
            <option value="<?= $s->id ?>" <?= $filter_id == $s->id ? 'selected' : '' ?>>
                <?= $s->nama ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Filter per Produk -->
<div class="col-md-3" id="filter-produk" style="display:none">
    <div class="form-group">
        <label>Pilih Produk</label>
        <select name="produk_id" class="form-control">
            <option value="">-- Semua Produk --</option>
            <?php foreach ($list_produk as $p): ?>
            <option value="<?= $p->id ?>" <?= $filter_id == $p->id ? 'selected' : '' ?>>
                <?= $p->nama_produk ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-group w-100">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="<?= base_url('laporan') ?>" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <?php
            if ($filter == 'sales')       echo 'Laporan Per Sales';
            elseif ($filter == 'produk')  echo 'Laporan Per Produk';
            else                          echo 'Laporan Per Periode';
            ?>
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>No Order</th>
                        <th>Pelanggan</th>
                        <th>Sales</th>
                        <th>Detail Produk</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; $grand_total = 0; ?>
                    <?php if (!empty($laporan)): ?>
                    <?php foreach ($laporan as $l): ?>
                    <?php $grand_total += $l->total_harga; ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $l->no_order ?></td>
                        <td><?= $l->nama_pelanggan ?></td>
                        <td><?= $l->nama_sales ?></td>
                        <td>
                            <?php $details = $this->SalesOrder_model->get_detail($l->id); ?>
                            <?php foreach ($details as $d): ?>
                            <small><?= $d->nama_produk ?> <span class="badge badge-primary">x<?= $d->jumlah ?></span></small><br>
                            <?php endforeach; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($l->tanggal)) ?></td>
                        <td>Rp <?= number_format($l->total_harga, 0, ',', '.') ?></td>
                        <td>
                            <?php $badges = ['draft'=>'secondary','dikirim'=>'info','selesai'=>'success','dibatalkan'=>'danger']; ?>
                            <span class="badge badge-<?= $badges[$l->status] ?>">
                                <?= strtoupper($l->status) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">Tidak ada data</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="6" class="text-right">GRAND TOTAL</th>
                        <th>Rp <?= number_format($grand_total, 0, ',', '.') ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
$(document).ready(function() {
    function cekFilter() {
        var val = $('#filter-type').val();
        $('#filter-sales').hide();
        $('#filter-produk').hide();
        if (val == 'sales')  $('#filter-sales').show();
        if (val == 'produk') $('#filter-produk').show();
    }

    cekFilter();

    $('#filter-type').on('change', function() {
        cekFilter();
    });
});
</script>