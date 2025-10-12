<?= $this->extend('templates/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="page-header mb-4">
        <h1 class="page-title">Galeri Tanaman Toga</h1>
        <p class="page-subtitle">Jelajahi berbagai macam tanaman obat keluarga yang bermanfaat di sekitar kita.</p>
    </div>

    <div class="row g-4">

        <?php foreach ($semua_tanaman as $tanaman): ?>

            <div class="col-sm-6 col-lg-4 col-xl-3 d-flex">
                <a href="<?= base_url('dashboard/tanaman/' . $tanaman['id']) ?>" class="card-link h-100">
                    <div class="card plant-card w-100">
                        <div class="card-image-wrapper">
                            <img src="<?= $tanaman['gambar'] ? base_url('uploads/' . $tanaman['gambar']) : 'https://via.placeholder.com/400x300.png/A9D8B8/333333?text=' . esc($tanaman['nama_tanaman']) ?>"
                                class="card-img-top" alt="<?= esc($tanaman['nama_tanaman']) ?>">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= esc($tanaman['nama_tanaman']) ?></h5>
                            <p class="card-text">
                                <?= esc(word_limiter($tanaman['konten'], 15)) ?>
                            </p>
                        </div>
                    </div>
                </a>
            </div>

        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>