<?= $this->include('templates/header') ?>

<!-- <div class="container my-5">
    <div class="row">
        <div class="col-md-5">
            <img src="https://via.placeholder.com/800x600.png/A9D8B8/333333?text=Kunyit" class="img-fluid rounded shadow-sm" alt="Nama Tanaman">
        </div>
        <div class="col-md-7">
            <h1>Kunyit</h1>
            <h5 class="text-muted mb-3"><i>Curcuma longa</i></h5>
            
            <p class="lead">Rempah serbaguna yang terkenal dengan khasiat anti-inflamasi dan antioksidannya. Sering digunakan dalam jamu dan masakan tradisional Indonesia sebagai pewarna alami dan penyedap.</p>

            <div class="mt-4">
                <h4>Manfaat Utama:</h4>
                <ul>
                    <li>Meredakan nyeri sendi</li>
                    <li>Meningkatkan daya tahan tubuh</li>
                    <li>Membantu mengatasi masalah pencernaan</li>
                    <li>Sebagai antioksidan alami</li>
                </ul>
            </div>
            
            <a href="<?= base_url('list-plant') ?>" class="btn btn-outline-success mt-4">Kembali ke Daftar</a>
        </div>
    </div>
</div> -->

<div class="container my-5">
    <div class="row">
        <div class="col-md-5">
            <img src="https://via.placeholder.com/800x600.png/A9D8B8/333333?text=<?= esc($tanaman['nama_tanaman']) ?>"
                class="img-fluid rounded shadow-sm" alt="<?= esc($tanaman['nama_tanaman']) ?>">
        </div>
        <div class="col-md-7">
            <h1><?= esc($tanaman['nama_tanaman']) ?></h1>
            <h5 class="text-muted mb-3"><i><?= esc($tanaman['nama_ilmiah']) ?></i></h5>

            <p class="lead">Deskripsi lengkap tentang <?= esc($tanaman['nama_tanaman']) ?> akan ditampilkan di sini dari
                tabel postingan.</p>

            <div class="mt-4">
                <h4>Manfaat Utama:</h4>
                <ul>
                    <li>(Data manfaat akan ditampilkan di sini)</li>
                </ul>
            </div>

            <a href="<?= base_url('dashboard/tanaman') ?>" class="btn btn-outline-success mt-4">Kembali ke Daftar</a>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>