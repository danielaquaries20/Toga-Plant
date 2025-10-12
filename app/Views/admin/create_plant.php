<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">Tambah Data Tanaman Baru</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/plants/store') ?>" method="post">
            <?= csrf_field() ?> <div class="mb-3">
                <label for="nama_tanaman" class="form-label">Nama Tanaman</label>
                <input type="text" class="form-control" id="nama_tanaman" name="nama_tanaman" required>
            </div>

            <div class="mb-3">
                <label for="nama_ilmiah" class="form-label">Nama Ilmiah (Opsional)</label>
                <input type="text" class="form-control" id="nama_ilmiah" name="nama_ilmiah">
            </div>

            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="<?= base_url('admin/plants') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>