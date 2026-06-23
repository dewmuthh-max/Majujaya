<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= $edit ? 'Edit' : 'Tambah' ?> Produk</h1>
    <a href="<?= base_url('produk') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="post" action="<?= base_url($edit ? 'produk/update/'.$produk->id : 'produk/simpan') ?>">
            <div class="form-group">
                <label>Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control"
                       value="<?= $edit ? $produk->kode_produk : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       value="<?= $edit ? $produk->nama_produk : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control"
                       value="<?= $edit ? $produk->harga : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="<?= $edit ? $produk->stok : '' ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
        </form>
    </div>
</div>