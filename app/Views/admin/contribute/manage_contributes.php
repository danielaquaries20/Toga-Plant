<?= $this->extend('admin/template/layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Kelola Tanaman</h1>
    <a href="<?= base_url('admin/contribute/create') ?>" class="btn btn-success">Tambah Data Kontribusi</a>
</div>

<p class="lead">Di halaman ini, Anda dapat menambah, mengedit, dan menghapus data tanaman.</p>

<div class="card mt-4">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">#ID</th>
                    <th scope="col">Kontributor</th>
                    <th scope="col">Barang</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datas as $item): ?>
                    <tr>
                        <th scope="row"><?= esc($item['id']) ?></th>
                        <td><?= esc($item['nama_kontributor']) ?></td>
                        <td><?= esc($item['barang_yang_dibawa']) ?></td>
                        <td><?= esc($item['created_at']) ?></td>
                        <td>
                            <a href="<?= base_url('admin/contribute/edit/' . $item['id']) ?>"
                                class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?= base_url('admin/contribute/delete/' . $item['id']) ?>" method="post"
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