<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3 { text-align: center; margin: 0; }
        p { text-align: center; margin: 2px 0; }
        .info-box { margin: 10px 0; text-align: center; }
        .badge-filter { 
            background: #4e73df; color: white; 
            padding: 3px 10px; border-radius: 10px; 
            font-size: 11px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #4e73df; color: white; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; vertical-align: top; }
        tr:nth-child(even) { background: #f2f2f2; }
        .total-row { font-weight: bold; background: #d1e7ff; }
        .footer { margin-top: 20px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <h3>PT MAJU JAYA</h3>
    <p>Laporan Penjualan</p>

    <div class="info-box">
        <?php if ($filter == 'produk' && !empty($filter_nama)): ?>
            <p><span class="badge-filter">Per Produk: <?= $filter_nama ?></span></p>
        <?php elseif ($filter == 'sales' && !empty($filter_nama)): ?>
            <p><span class="badge-filter">Per Sales: <?= $filter_nama ?></span></p>
        <?php else: ?>
            <p><span class="badge-filter">Per Periode</span></p>
        <?php endif; ?>

        <?php if ($tgl_awal && $tgl_akhir): ?>
        <p>Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> - <?= date('d/m/Y', strtotime($tgl_akhir)) ?></p>
        <?php endif; ?>
    </div>

    <table>
        <thead>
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
            <?php $no = 1; $grand_total = 0; foreach ($laporan as $l): ?>
            <?php $grand_total += $l->total_harga; ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $l->no_order ?></td>
                <td><?= $l->nama_pelanggan ?></td>
                <td><?= $l->nama_sales ?></td>
                <td>
                    <?php foreach ($l->detail as $d): ?>
                    - <?= $d->nama_produk ?> x<?= $d->jumlah ?><br>
                    <?php endforeach; ?>
                </td>
                <td><?= date('d/m/Y', strtotime($l->tanggal)) ?></td>
                <td>Rp <?= number_format($l->total_harga, 0, ',', '.') ?></td>
                <td><?= strtoupper($l->status) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="6" align="right">GRAND TOTAL</td>
                <td>Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: <?= date('d/m/Y H:i:s') ?>
    </div>
</body>
</html>