<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Kelola Tanaman</h1>
    <a href="<?= base_url('admin/plants/create') ?>" class="btn btn-success">Tambah Data Tanaman</a>
</div>

<p class="lead">Di halaman ini, Anda dapat menambah, mengedit, dan menghapus data tanaman.</p>

<div class="card mt-4">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">#ID</th>
                    <th scope="col">Gambar</th>
                    <th scope="col">Nama Tanaman</th>
                    <th scope="col">Judul Postingan</th>
                    <th scope="col">Video Terkait</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tanaman as $item): ?>
                    <tr>
                        <th scope="row"><?= esc($item['id']) ?></th>
                        <td>
                            <?php if (!empty($item['gambar'])): ?>
                                <img src="<?= base_url('uploads/plants/' . $item['gambar']) ?>"
                                    alt="<?= esc($item['nama_tanaman']) ?>" height="50">
                            <?php else: ?>
                                <small>Tidak ada gambar</small>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($item['nama_tanaman']) ?></td>
                        <td><?= esc($item['judul_postingan']) ?></td>
                        <td><?= esc($item['judul_video']) ?></td>
                        <td>
                            <a href="<?= base_url('admin/plants/edit/' . $item['id']) ?>"
                                class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?= base_url('admin/plants/delete/' . $item['id']) ?>" method="post"
                                class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat diurungkan.')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>