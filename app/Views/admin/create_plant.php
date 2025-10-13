<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">Tambah Data Tanaman Baru</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/plants/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <h5 class="mt-4">Data Tanaman</h5>
            <div class="mb-3">
                <label for="nama_tanaman" class="form-label">Nama Tanaman</label>
                <input type="text" class="form-control" name="nama_tanaman" required>
            </div>
            <div class="mb-3">
                <label for="nama_ilmiah" class="form-label">Nama Ilmiah</label>
                <input type="text" class="form-control" name="nama_ilmiah">
            </div>

            <hr>

            <h5 class="mt-4">Data Postingan Terkait</h5>
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Postingan</label>
                <input type="text" class="form-control" name="judul" required>
            </div>
            <div class="mb-3">
                <label for="konten" class="form-label">Konten/Deskripsi</label>
                <textarea class="form-control" name="konten" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Tanaman</label>

                <input type="file" class="form-control" name="gambar" id="gambar" onchange="previewImage()">

                <img id="image-preview" class="mt-2" style="display: none; height: 150px; object-fit: cover;">
            </div>

            <?php if (!empty($tanaman['gambar'])): ?>
                <div class="mt-2">
                    <p>Gambar saat ini:</p>
                    <img src="<?= base_url('uploads/plants/' . $tanaman['gambar']) ?>"
                        alt="<?= esc($tanaman['nama_tanaman']) ?>" height="100">
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="<?= base_url('admin/plants') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>