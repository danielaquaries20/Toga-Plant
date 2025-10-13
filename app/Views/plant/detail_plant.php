<?= $this->include('templates/header') ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card plant-card shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <div class="plant-detail-content">
                        <img src="<?= $tanaman['gambar'] ? base_url('uploads/plants/' . $tanaman['gambar']) : 'https://via.placeholder.com/800x600.png/A9D8B8/333333?text=Gambar' ?>"
                            class="plant-detail-image" alt="<?= esc($tanaman['nama_tanaman']) ?>">

                        <h1 class="page-title mb-1"><?= esc($tanaman['nama_tanaman']) ?></h1>
                        <h5 class="text-muted mb-3"><i><?= esc($tanaman['nama_ilmiah']) ?></i></h5>
                        <hr class="my-4">
                        <h4 style="color: #2e7d32; font-weight: 600;">Deskripsi & Manfaat</h4>
                        <p class="card-text mt-3">
                            <?= nl2br(esc($tanaman['konten'])) ?>
                        </p>
                    </div>

                    <a href="<?= base_url('dashboard/plants') ?>" class="btn plant-btn mt-4">
                        ← Kembali ke Galeri
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>