<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Buat Sales Order Baru</h1>
    <a href="<?= base_url('sales_order') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="post" action="<?= base_url('sales_order/simpan') ?>">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>No. Order</label>
                        <input type="text" name="no_order" class="form-control"
                               value="<?= $no_order ?>" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <select name="pelanggan_id" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= $p->id ?>"><?= $p->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <hr>
            <h6 class="font-weight-bold text-primary mb-3">Detail Produk</h6>

            <div id="detail-container">
                <div class="row detail-row mb-2 align-items-center">
                    <div class="col-md-5">
                        <select name="produk_id[]" class="form-control produk-select" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($produk as $p): ?>
                            <option value="<?= $p->id ?>" data-harga="<?= $p->harga ?>">
                                <?= $p->nama_produk ?> - Rp <?= number_format($p->harga, 0, ',', '.') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="jumlah[]" class="form-control jumlah-input"
                               placeholder="Jumlah" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control subtotal-display"
                               placeholder="Subtotal" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm btn-remove-row">
                            <i class="fas fa-times"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" id="add-row" class="btn btn-success btn-sm mt-2 mb-3">
                <i class="fas fa-plus"></i> Tambah Produk
            </button>

            <hr>
            <div class="text-right mb-3">
                <h5>Total: <strong class="text-primary" id="grand-total">Rp 0</strong></h5>
            </div>

            <input type="hidden" name="submit" value="1">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Order
            </button>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
$(document).ready(function() {

    var produkOptions = '';
    <?php foreach ($produk as $p): ?>
    produkOptions += '<option value="<?= $p->id ?>" data-harga="<?= $p->harga ?>"><?= $p->nama_produk ?> - Rp <?= number_format($p->harga, 0, ',', '.') ?></option>';
    <?php endforeach; ?>

    function getRowTemplate() {
        return '<div class="row detail-row mb-2 align-items-center">' +
            '<div class="col-md-5">' +
                '<select name="produk_id[]" class="form-control produk-select" required>' +
                    '<option value="">-- Pilih Produk --</option>' +
                    produkOptions +
                '</select>' +
            '</div>' +
            '<div class="col-md-2">' +
                '<input type="number" name="jumlah[]" class="form-control jumlah-input" placeholder="Jumlah" min="1" required>' +
            '</div>' +
            '<div class="col-md-3">' +
                '<input type="text" class="form-control subtotal-display" placeholder="Subtotal" readonly>' +
            '</div>' +
            '<div class="col-md-2">' +
                '<button type="button" class="btn btn-danger btn-sm btn-remove-row">' +
                    '<i class="fas fa-times"></i> Hapus' +
                '</button>' +
            '</div>' +
        '</div>';
    }

    $('#add-row').on('click', function() {
        $('#detail-container').append(getRowTemplate());
    });

    $(document).on('click', '.btn-remove-row', function() {
        if ($('.detail-row').length > 1) {
            $(this).closest('.detail-row').remove();
            hitungTotal();
        } else {
            alert('Minimal harus ada 1 produk!');
        }
    });

    $(document).on('change keyup', '.produk-select, .jumlah-input', function() {
        var row      = $(this).closest('.detail-row');
        var harga    = parseFloat(row.find('.produk-select option:selected').data('harga')) || 0;
        var jumlah   = parseInt(row.find('.jumlah-input').val()) || 0;
        var subtotal = harga * jumlah;
        row.find('.subtotal-display').val('Rp ' + subtotal.toLocaleString('id-ID'));
        hitungTotal();
    });

    function hitungTotal() {
        var total = 0;
        $('.detail-row').each(function() {
            var harga  = parseFloat($(this).find('.produk-select option:selected').data('harga')) || 0;
            var jumlah = parseInt($(this).find('.jumlah-input').val()) || 0;
            total += harga * jumlah;
        });
        $('#grand-total').text('Rp ' + total.toLocaleString('id-ID'));
    }

});
</script>