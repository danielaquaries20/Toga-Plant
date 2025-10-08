<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Herbal Care</title>
    <style>
        /* Reset dan body styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%); /* Gradasi hijau lembut sebagai fallback */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden; /* Hindari horizontal scroll */
        }

        /* Container utama: Full-width adaptif */
        .register-wrapper {
            display: flex;
            width: 100vw; /* Full lebar viewport */
            height: 100vh; /* Full tinggi viewport */
            flex-direction: row; /* Default horizontal untuk desktop */
        }

        /* Bagian kiri: Area gambar - 50% lebar pada desktop */
        .left-panel {
            flex: 1; /* Mengisi setengah lebar */
            background-image: url('<?= base_url('/asset/images-asset/login_image.png'); ?>'); /* Gambar tanaman obat */
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* Overlay teks di gambar kiri - scalable */
        .left-overlay {
            background: rgba(46, 125, 50, 0.7); /* Overlay hijau gelap semi-transparan */
            color: white;
            padding: 3rem 2rem; /* Padding lebih besar untuk device lebar */
            border-radius: 15px;
            text-align: center;
            max-width: 90%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-10px); /* Sedikit elevasi untuk depth */
        }

        .left-overlay h2 {
            font-size: clamp(1.5rem, 4vw, 2.5rem); /* Responsive font size */
            margin-bottom: 1rem;
            color: #fff;
        }

        .left-overlay p {
            font-size: clamp(1rem, 2.5vw, 1.2rem);
            line-height: 1.5;
        }

        /* Ikon daun di overlay kiri - scalable */
        .leaf-icon-left {
            width: clamp(40px, 8vw, 80px); /* Responsive size */
            height: clamp(40px, 8vw, 80px);
            margin: 0 auto 1rem;
            fill: #a5d6a7; /* Hijau muda */
            opacity: 0.8;
        }

        /* Bagian kanan: Form register - 50% lebar pada desktop */
        .right-panel {
            flex: 1;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            min-height: 100vh;
        }

        .register-container {
            width: 100%;
            max-width: 450px; /* Maksimal sedikit lebih lebar untuk device besar */
            text-align: center;
            position: relative;
            border: 2px solid #a5d6a7; /* Border hijau muda */
            border-radius: 20px;
            padding: 2.5rem; /* Padding lebih besar */
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Header form */
        .register-header {
            margin-bottom: 2rem;
        }

        .register-header h1 {
            color: #2e7d32; /* Hijau gelap */
            font-size: clamp(1.5rem, 4vw, 2rem); /* Responsive */
            margin-bottom: 0.5rem;
        }

        .register-header p {
            color: #4caf50; /* Hijau */
            font-size: clamp(0.9rem, 2vw, 1rem);
            margin-bottom: 1rem;
        }

        /* Ikon daun di form - scalable */
        .leaf-icon {
            width: clamp(30px, 6vw, 50px);
            height: clamp(30px, 6vw, 50px);
            margin: 0 auto 1rem;
            fill: #81c784; /* Hijau muda */
        }

        /* Form styling */
        .register-form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 1.5rem; /* Lebih spacing untuk form register yang lebih panjang */
            text-align: left;
        }

        .form-group label {
            display: block;
            color: #2e7d32;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #a5d6a7;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
            resize: vertical; /* Hanya resize vertikal untuk textarea */
        }

        .form-group textarea {
            min-height: 80px; /* Tinggi minimal untuk alamat */
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4caf50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        /* Tombol register */
        .register-btn {
            background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s;
            margin-top: 1rem;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        /* Link kembali ke login */
        .register-links {
            margin-top: 1.5rem;
        }

        .register-links a {
            color: #4caf50;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .register-links a:hover {
            text-decoration: underline;
        }

        /* Responsif: Tablet (768px - 1024px) */
        @media (max-width: 1024px) {
            .register-wrapper {
                flex-direction: row; /* Tetap horizontal */
            }

            .right-panel {
                padding: 1.5rem;
            }

            .register-container {
                max-width: 400px;
                padding: 2rem;
            }
        }

        /* Responsif: Mobile portrait (<768px) - Stack vertikal */
        @media (max-width: 767px) {
            .register-wrapper {
                flex-direction: column; /* Vertikal stack */
                height: auto; /* Auto height agar konten tidak terpotong */
                min-height: 100vh;
            }

            .left-panel {
                flex: none;
                height: 40vh; /* Gambar lebih pendek di mobile */
                min-height: 300px; /* Minimum untuk device kecil */
            }

            .right-panel {
                flex: none;
                min-height: auto;
                padding: 1rem;
                height: auto;
            }

            .register-container {
                max-width: none; /* Full width di mobile */
                margin: 1rem;
                padding: 1.5rem;
                border-radius: 15px;
            }

            .left-overlay {
                padding: 1.5rem 1rem;
                max-width: 95%;
            }

            .left-overlay h2 {
                font-size: 1.3rem;
            }

            .left-overlay p {
                font-size: 0.95rem;
            }

            .form-group {
                margin-bottom: 1.2rem;
            }
        }

        /* Responsif: Mobile landscape (orientasi horizontal) */
        @media (max-width: 767px) and (orientation: landscape) {
            .left-panel {
                height: 50vh; /* Lebih tinggi di landscape */
            }

            .right-panel {
                padding: 1rem;
            }
        }

        /* Responsif: Desktop sangat lebar (>1440px) - Opsional scaling */
        @media (min-width: 1440px) {
            .left-overlay {
                padding: 4rem 3rem; /* Lebih luas di layar besar */
            }

            .register-container {
                max-width: 500px;
                padding: 3rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <!-- Bagian kiri: Area gambar dengan overlay -->
        <div class="left-panel">
            <div class="left-overlay">
                <!-- Ikon daun SVG sederhana -->
                <svg class="leaf-icon-left" viewBox="0 0 100 100">
                    <path d="M50 20 C30 10, 20 40, 40 60 C50 70, 60 50, 70 60 C80 40, 70 10, 50 20 Z" />
                </svg>
                <h2>Bergabunglah dengan Komunitas Herbal</h2>
                <p>Daftar sekarang untuk akses pengetahuan tanaman obat alami dan tips kesehatan tradisional. Mulai perjalanan sehat Anda hari ini!</p>
            </div>
        </div>

        <!-- Bagian kanan: Form register -->
        <div class="right-panel">
            <div class="register-container">
                <!-- Ikon daun SVG sederhana untuk header -->
                <svg class="leaf-icon" viewBox="0 0 100 100">
                    <path d="M50 20 C30 10, 20 40, 40 60 C50 70, 60 50, 70 60 C80 40, 70 10, 50 20 Z" />
                </svg>

                <div class="register-header">
                    <h1>Herbal Care Register</h1>
                    <p>Buat akun baru Anda</p>
                </div>

                <form class="register-form" id="registerForm" method="post" enctype="multipart/form-data" action="<?= base_url('register') ?>">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap Anda">
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required placeholder="Masukkan username Anda">
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" required placeholder="Masukkan alamat lengkap Anda"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Buat password (minimal 6 karakter)">
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Konfirmasi Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Ulangi password">
                    </div>

                    <button type="submit" class="register-btn">Daftar ke Herbal Care</button>
                </form>

                <div class="register-links">
                    <p>Sudah punya akun? <a href="<?= base_url('/') ?>">Login di sini</a></p> <!-- Ganti dengan file login Anda -->
                </div>
            </div>
        </div>
    </div>
</body>
</html>
