<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= $edit ? 'Edit' : 'Tambah' ?> Pelanggan</h1>
    <a href="<?= base_url('index.php/pelanggan') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="post" action="<?= base_url($edit ? 'index.php/pelanggan/update/'.$pelanggan->id : 'index.php/pelanggan/simpan') ?>">
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= $edit ? $pelanggan->nama : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= $edit ? $pelanggan->alamat : '' ?></textarea>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon" class="form-control"
                       value="<?= $edit ? $pelanggan->telepon : '' ?>">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="<?= base_url('index.php/pelanggan') ?>" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
</div>