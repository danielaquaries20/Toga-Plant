<nav class="sidebar" id="sidebar">
    <ul>
        <li onclick="window.location.href='<?= base_url('dashboard') ?>'">
            <span>Beranda</span>
        </li>

        <li class="active" onclick="setActive(this)">
            <span>List Tanaman</span>
        </li>

    </ul>
</nav>

<main class="main-feed">
    <div class="container">
        <h1 class="mb-4">Galeri Tanaman Toga</h1>
        <div class="row g-4 mt-4">
            <?php foreach ($semua_tanaman as $tanaman): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card plant-card" style="margin-bottom: 20px;">
                        <img src="<?= 'https://via.placeholder.com/400x300.png/A9D8B8/333333?text=' . esc($tanaman['nama_tanaman']) ?>"
                            class="card-img-top" alt="<?= esc($tanaman['nama_tanaman']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($tanaman['nama_tanaman']) ?></h5>
                            <p class="card-text"><?= esc(word_limiter($tanaman['konten'], 15)) ?></p>
                            <a href="<?= base_url('dashboard/tanaman/' . $tanaman['id']) ?>" class="btn plant-btn">Lihat
                                Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html,
    body {
        height: 100%;
        font-family: 'Poppins', sans-serif;
        background-color: #fafafa;
        color: #262626;
        overflow-x: hidden;
    }

    /* Header */
    header {
        background-color: white;
        color: #262626;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #4CAF50;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 100;
    }

    .logo {
        font-size: 22px;
        font-weight: 600;
        color: #4CAF50;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .logo::before {
        content: '🌿';
        font-size: 22px;
    }

    .search-bar {
        flex: 1;
        max-width: 350px;
        margin: 0 20px;
        padding: 10px 16px;
        border: 1px solid #dbdbdb;
        border-radius: 25px;
        font-size: 14px;
        background-color: #fff;
        transition: border-color 0.2s ease;
    }

    .search-bar:focus {
        border-color: #4CAF50;
        outline: none;
    }

    /* Sidebar */
    .sidebar {
        width: 400px;
        background-color: white;
        padding: 24px 20px;
        border-right: 1px solid #e0e0e0;
        position: fixed;
        top: 60px;
        left: 0;
        height: calc(100vh - 60px);
        overflow-y: auto;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
        z-index: 90;
    }

    .sidebar ul {
        list-style: none;
    }

    .sidebar li {
        margin: 12px 0;
        display: flex;
        align-items: center;
        gap: 18px;
        cursor: pointer;
        padding: 16px 24px;
        border-radius: 14px;
        transition: all 0.2s ease;
        font-size: 20px;
    }

    .sidebar li:hover {
        background-color: #f4fef5;
        border: 1px solid #b7e4c7;
    }

    .sidebar li.active {
        background-color: #e8f5e9;
        border: 1px solid #4CAF50;
        color: #2e7d32;
        font-weight: 600;
    }

    .sidebar-icon {
        width: 24px;
        height: 24px;
        fill: #4CAF50;
        flex-shrink: 0;
    }

    /* Main Feed */
    .main-feed {
        margin-top: 80px;
        margin-left: 380px;
        padding: 20px 30px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        max-width: calc(100vw - 400px);
        /* sesuaikan lebar layar & sidebar */
        transition: margin-left 0.3s ease;
    }

    .post {
        background: white;
        border-radius: 18px;
        border: 1px solid #dbdbdb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 780px;
        overflow: hidden;
    }

    .post:hover {
        border-color: #4CAF50;
    }

    .post-header {
        display: flex;
        align-items: center;
        padding: 14px;
        gap: 12px;
    }

    .post-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(45deg, #4CAF50, #66BB6A);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }

    .post-user {
        font-weight: 600;
        color: #262626;
    }

    .post-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }

    .post-caption {
        padding: 14px;
        font-size: 14px;
        color: #262626;
    }

    .post-actions {
        padding: 0 14px 14px;
        display: flex;
        gap: 10px;
    }

    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #8e8e8e;
        padding: 6px 10px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .action-btn:hover {
        color: #4CAF50;
        background-color: #f5f5f5;
    }

    .action-icon {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    /* Responsive (mobile) */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            width: 260px;
        }

        .toggle-btn {
            display: block;
        }

        .main-feed {
            margin-left: 0;
        }
    }

    /* Toggle Button (Mobile) */
    .toggle-btn {
        position: fixed;
        top: 70px;
        left: 15px;
        background: white;
        color: #4CAF50;
        border: 1px solid #4CAF50;
        padding: 10px;
        border-radius: 50%;
        cursor: pointer;
        z-index: 200;
        display: none;
    }

    .toggle-btn:hover {
        background-color: #4CAF50;
        color: white;
    }

    /* Ini adalah styling utama untuk setiap kartu tanaman */
    .plant-card {
        border: none;
        /* Menghilangkan border standar */
        border-radius: 15px;
        /* Membuat sudut lebih melengkung */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        /* Memberi bayangan halus */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        /* Animasi saat disentuh mouse */
        overflow: hidden;
        /* Memastikan gambar tetap di dalam sudut melengkung */
    }

    /* Efek saat mouse diarahkan ke kartu */
    .plant-card:hover {
        transform: translateY(-10px);
        /* Kartu akan sedikit terangkat */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        /* Bayangan menjadi lebih jelas */
    }

    .plant-card .card-img-top {
        height: 200px;
        object-fit: cover;
        /* Membuat gambar selalu pas tanpa distorsi */
    }

    .plant-card .card-body {
        padding: 25px;
    }

    .plant-card .card-title {
        font-weight: 600;
        color: #1B5E20;
        /* Hijau lebih pekat untuk judul */
    }

    .plant-card .card-text {
        font-weight: 300;
        font-size: 0.9rem;
        color: #555;
    }

    /* Styling untuk tombol "Lihat Detail" */
    .plant-btn {
        background-color: #4CAF50;
        /* Warna hijau segar */
        border: none;
        border-radius: 50px;
        /* Membuat tombol berbentuk kapsul */
        padding: 8px 25px;
        font-weight: 400;
        transition: background-color 0.3s ease;
    }

    .plant-btn:hover {
        background-color: #388E3C;
        /* Warna hijau menjadi sedikit lebih gelap */
    }
</style>