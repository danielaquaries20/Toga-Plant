<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Taman Toga - Sosial Media Herbal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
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
        /* .main-feed {
            margin-top: 80px;
            margin-left: 400px;
            padding: 20px 30px;
            width: calc(100% - 400px);
            transition: margin-left 0.3s ease;
        } */

        /* .main-feed {
            margin-top: 60px;
            margin-left: 400px;
            padding: 30px;
            width: calc(100% - 400px);
            transition: margin-left 0.3s ease;
        } */

        .main-feed {
            margin-top: 80px;
            margin-left: 400px;
            padding: 20px 30px;
            width: calc(100% - 400px);
            transition: margin-left 0.3s ease;
        }

        /* .main-feed .container-fluid .row {
            display: flex;
            flex-wrap: wrap;
        } */

        /* .main-feed .container-fluid {
            width: 100%;
            max-width: none;
        } */



        .post {
            background: white;
            border-radius: 18px;
            border: 1px solid #dbdbdb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            width: 100%;
            /* max-width: 780px; */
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

        /* === Gaya untuk Halaman Galeri Tanaman === */

        /* Header Halaman */
        .page-header {
            border-left: 5px solid #4CAF50;
            padding-left: 1.5rem;
            margin-bottom: 2rem !important;
        }

        .page-title {
            color: #2e7d32;
            font-weight: 600;
            font-size: 2.25rem;
        }

        .page-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
        }

        /* Desain Kartu Tanaman yang Diperbarui */
        .plant-card {
            margin-bottom: 1.5rem;
            border: 1px solid #e0e0e0;
            border-radius: 18px;
            /* Sudut lebih melengkung */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease-in-out;
            overflow: hidden;
            /* Penting untuk gambar */
        }

        .plant-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            border-color: #4CAF50;
        }

        .card-image-wrapper {
            overflow: hidden;
            height: 200px;
            position: relative;
        }

        .plant-card .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .plant-card:hover .card-img-top {
            transform: scale(1.05);
            /* Efek zoom saat disentuh */
        }

        .plant-card .card-body {
            padding: 1.5rem;
        }

        .plant-card .card-title {
            font-weight: 600;
            color: #2e7d32;
            /* Hijau gelap */
            margin-bottom: 0.75rem;
        }

        .plant-card .card-text {
            color: #555;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* Desain Tombol yang Baru */
        .plant-btn {
            background-color: #e8f5e9;
            /* Latar belakang hijau sangat muda */
            color: #2e7d32;
            /* Teks hijau gelap */
            border: 1px solid #a5d6a7;
            border-radius: 50px;
            font-weight: 600;
            padding: 10px 24px;
            transition: all 0.3s ease;
        }

        .plant-btn:hover {
            background-color: #4CAF50;
            /* Latar belakang hijau solid saat disentuh */
            color: #fff;
            /* Teks menjadi putih */
            transform: scale(1.05);
        }

        a.card-link {
            text-decoration: none;
            /* Menghilangkan garis bawah */
            color: inherit;
            /* Mengambil warna teks dari parent (tidak biru) */
            display: block;
            /* Membuat link mengisi ruang seperti div */
        }

        a.card-link:hover {
            text-decoration: none;
            /* Pastikan tidak ada garis bawah saat di-hover */
            color: inherit;
            /* Pastikan warna teks tidak berubah saat di-hover */
        }

    </style>
</head>

<body>
    <?php $current_uri = uri_string(); ?>
    <header>
        <div class="logo">Taman Toga</div>
        <input type="text" class="search-bar" placeholder="Cari tanaman obat..." />
    </header>

    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <ul>
            <li class="<?= ($current_uri == 'dashboard') ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard') ?>'">
                <svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                    <!-- Pot tanaman (cokelat) -->
                    <rect x="10" y="24" width="12" height="6" rx="1" fill="#8B4513" stroke="#654321"
                        stroke-width="0.5" />

                    <!-- Batang tanaman (hijau tua) -->
                    <rect x="15" y="14" width="2" height="10" fill="#228B22" />

                    <!-- Daun atas (hijau muda) -->
                    <ellipse cx="13" cy="16" rx="4" ry="2" fill="#32CD32" transform="rotate(-20 13 16)" />

                    <!-- Daun tengah (hijau muda) -->
                    <ellipse cx="19" cy="20" rx="3" ry="1.5" fill="#32CD32" transform="rotate(20 19 20)" />

                    <!-- Elemen beranda: Garis sederhana seperti rumah di latar (opsional, transparan) -->
                    <path d="M3 26 L16 16 L29 26" fill="none" stroke="#90EE90" stroke-width="0.5" opacity="0.5" />
                </svg>
                <span>Beranda</span>
            </li>

            <li class="<?= (strpos($current_uri, 'dashboard/plants') !== false) ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard/plants') ?>'">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5-10-5-10 5z" fill="none" stroke="currentColor"
                        stroke-width="2" />
                    <path d="M2 12l10 5 10-5" fill="none" stroke="currentColor" stroke-width="2" />
                </svg>
                <span>List Tanaman</span>
            </li>

            <li class="<?= ($current_uri == 'dashboard/search') ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard/search') ?>'">
                <svg class="sidebar-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <!-- Lingkaran search (kaca pembesar) -->
                    <circle cx="11" cy="11" r="8" fill="none" stroke="currentColor" stroke-width="2" />
                    <!-- Garis handle search -->
                    <path d="M21 21l-4.35-4.35" fill="none" stroke="currentColor" stroke-width="2" />
                    <!-- Aksen daun tanaman di dalam lingkaran (tema Toga) -->
                    <path d="M9 9l2 3 1 -2 2 1" fill="none" stroke="#4CAF50" stroke-width="1.5" stroke-linecap="round"
                        opacity="0.8" />
                    <!-- Batang daun sederhana -->
                    <path d="M11 12v-2" fill="none" stroke="#4CAF50" stroke-width="1" opacity="0.6" />
                </svg>
                <span>Telusuri</span>
            </li>

            <li class="<?= ($current_uri == 'dashboard/favorite') ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard/favorite') ?>'">
                <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <!-- Bintang favorit (kuning keemasan, disederhanakan) -->
                    <polygon points="12,1.5 14.5,9 21,9 15.5,13.5 17.5,21 12,16.5 6.5,21 8.5,13.5 3,9 9.5,9"
                        fill="#FFD700" stroke="#FFA500" stroke-width="0.3" />

                    <!-- Daun kecil tema tanaman (hijau muda, minimal) -->
                    <ellipse cx="7.5" cy="7.5" rx="1.5" ry="0.8" fill="#32CD32" transform="rotate(-30 7.5 7.5)" />
                    <ellipse cx="16.5" cy="6" rx="1.5" ry="0.8" fill="#32CD32" transform="rotate(30 16.5 6)" />
                    <ellipse cx="6" cy="15" rx="1.2" ry="0.8" fill="#32CD32" transform="rotate(-20 6 15)" />
                    <ellipse cx="18" cy="16.5" rx="1.2" ry="0.8" fill="#32CD32" transform="rotate(20 18 16.5)" />
                </svg>
                <span>Favorit</span>
            </li>

            <li class="<?= ($current_uri == 'dashboard/add-post') ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard/add-post') ?>'">
                <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <!-- Simbol plus untuk posting (hitam/hijau tua) -->
                    <line x1="12" y1="6" x2="12" y2="18" stroke="#228B22" stroke-width="2" />
                    <line x1="6" y1="12" x2="18" y2="12" stroke="#228B22" stroke-width="2" />

                    <!-- Daun kecil tema tanaman (hijau muda, di sekitar plus) -->
                    <ellipse cx="5" cy="8" rx="2" ry="1" fill="#32CD32" transform="rotate(-30 5 8)" />
                    <ellipse cx="19" cy="7" rx="2" ry="1" fill="#32CD32" transform="rotate(30 19 7)" />
                    <ellipse cx="4" cy="16" rx="1.5" ry="1" fill="#32CD32" transform="rotate(-20 4 16)" />
                    <ellipse cx="20" cy="17" rx="1.5" ry="1" fill="#32CD32" transform="rotate(20 20 17)" />
                </svg>
                <span>Tambah Post</span>
            </li>

            <li class="<?= ($current_uri == 'dashboard/profile') ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard/profile') ?>'">
                <svg width="28" height="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg">
                    <!-- Kepala profil (abu-abu netral) -->
                    <circle cx="14" cy="14" r="9.3" fill="#A9A9A9" stroke="#808080" stroke-width="0.6" />

                    <!-- Daun sebagai rambut tema tanaman (hijau muda) -->
                    <ellipse cx="9.3" cy="7" rx="3.5" ry="1.75" fill="#32CD32" transform="rotate(-20 9.3 7)" />
                    <ellipse cx="18.7" cy="5.8" rx="3.5" ry="1.75" fill="#32CD32" transform="rotate(20 18.7 5.8)" />
                    <ellipse cx="14" cy="4.7" rx="2.3" ry="1.2" fill="#32CD32" />

                    <!-- Mata dan mulut sederhana (opsional, untuk ekspresi ramah) -->
                    <circle cx="11.7" cy="12.9" r="0.6" fill="#000" />
                    <circle cx="16.3" cy="12.9" r="0.6" fill="#000" />
                    <path d="M10.5 16.3 Q14 18.7 17.5 16.3" fill="none" stroke="#000" stroke-width="0.6" />
                </svg>
                <span>Profil</span>
            </li>

            <li class="<?= ($current_uri == 'dashboard/settings') ? 'active' : '' ?>"
                onclick="window.location.href='<?= base_url('dashboard/settings') ?>'">
                <svg width="28" height="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg">
                    <!-- Lingkaran gear utama (abu-abu) -->
                    <circle cx="14" cy="14" r="10.5" fill="none" stroke="#808080" stroke-width="1.75" />
                    <circle cx="14" cy="14" r="5.8" fill="none" stroke="#808080" stroke-width="1.75" />

                    <!-- Gigi gear (dengan elemen daun hijau) -->
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(0 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(45 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(90 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(135 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(180 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(225 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(270 24.5 14)" />
                    <rect x="24.5" y="12.3" width="3.5" height="3.5" fill="#808080" transform="rotate(315 24.5 14)" />

                    <!-- Daun kecil pada gigi tema tanaman (hijau muda, minimal) -->
                    <ellipse cx="26.2" cy="10.5" rx="1.2" ry="0.6" fill="#32CD32" transform="rotate(-30 26.2 10.5)" />
                    <ellipse cx="21" cy="26.2" rx="1.2" ry="0.6" fill="#32CD32" transform="rotate(30 21 26.2)" />
                    <ellipse cx="7" cy="21" rx="1.2" ry="0.6" fill="#32CD32" transform="rotate(-20 7 21)" />
                    <ellipse cx="10.5" cy="6.4" rx="1.2" ry="0.6" fill="#32CD32" transform="rotate(20 10.5 6.4)" />
                </svg>
                <span>Pengaturan</span>
            </li>

            <li onclick="konfirmasiLogout(event)">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 
          2.59L17 17l5-5z" />
                    <path d="M4 5h8V3H4z" />
                </svg>
                <span>Keluar</span>
            </li>

        </ul>
    </nav>

    <!-- Feed -->
    <main class="main-feed">
        <?= $this->renderSection('content') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        function toggleSidebar() {
            sidebar.classList.toggle('hidden');
        }

        // function setActive(el) {
        //     document.querySelectorAll('.sidebar li').forEach(li => li.classList.remove('active'));
        //     el.classList.add('active');
        // }

        // const sidebar = document.getElementById('sidebar');
        // function toggleSidebar() {
        //     sidebar.classList.toggle('hidden');
        // }

        // Fungsi untuk konfirmasi logout
        function konfirmasiLogout(event) {
            event.preventDefault(); // Mencegah link pindah halaman

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sesi ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4CAF50',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Arahkan ke URL logout jika dikonfirmasi
                    window.location.href = "<?= base_url('logout') ?>";
                }
            });
        }
    </script>

</body>

</html>