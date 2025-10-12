<?= $this->include('templates/header') ?>

<div class="container my-5">
    <div class="header-section text-center">
        <h1>Galeri Tanaman Toga</h1>
        <p class="lead">Jelajahi berbagai macam tanaman obat keluarga yang bermanfaat di sekitar kita.</p>
    </div>

    <!-- <div class="row g-4 mt-4">
        <div class="col-md-6 col-lg-4">
            <div class="card plant-card">
                <img src="https://via.placeholder.com/400x300.png/A9D8B8/333333?text=Kunyit" class="card-img-top" alt="Tanaman Kunyit">
                <div class="card-body">
                    <h5 class="card-title">Kunyit (Curcuma longa)</h5>
                    <p class="card-text">Rempah serbaguna yang terkenal dengan khasiat anti-inflamasi dan antioksidannya.</p>
                    <a href="<?= base_url('detail-plant/kunyit') ?>" class="btn btn-primary plant-btn">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div> -->

    <div class="row g-4 mt-4">

        <?php foreach ($semua_tanaman as $tanaman): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card plant-card">
                    <img src="<?= $tanaman['gambar'] ? base_url('uploads/' . $tanaman['gambar']) : 'https://via.placeholder.com/400x300.png/A9D8B8/333333?text=' . esc($tanaman['nama_tanaman']) ?>"
                        class="card-img-top" alt="<?= esc($tanaman['nama_tanaman']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($tanaman['nama_tanaman']) ?></h5>
                        <p class="card-text"><?= esc(word_limiter($tanaman['konten'], 15)) ?></p>
                        <a href="<?= base_url('detail-plant/' . $tanaman['id']) ?>" class="btn btn-primary plant-btn">Lihat
                            Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

</div>

<?= $this->include('templates/footer') ?>