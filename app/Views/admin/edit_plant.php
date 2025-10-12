<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">Edit Data Tanaman</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/plants/update/' . $tanaman['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="nama_tanaman" class="form-label">Nama Tanaman</label>
                <input type="text" class="form-control" id="nama_tanaman" name="nama_tanaman" value="<?= esc($tanaman['nama_tanaman']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="nama_ilmiah" class="form-label">Nama Ilmiah (Opsional)</label>
                <input type="text" class="form-control" id="nama_ilmiah" name="nama_ilmiah" value="<?= esc($tanaman['nama_ilmiah']) ?>">
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="<?= base_url('admin/plants') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>