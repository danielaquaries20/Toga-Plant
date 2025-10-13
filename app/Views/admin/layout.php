<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toga Plant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            background-color: #343a40;
            color: white;
        }

        .stat-card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <?php $current_uri = uri_string(); ?>
    <div class="d-flex">
        <div class="sidebar p-3 d-flex flex-column">
            <h4 class="mb-4">🌿 Admin Panel</h4>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="<?= base_url('admin/dashboard') ?>"
                        class="nav-link <?= ($current_uri == 'admin/dashboard') ? 'active' : 'text-white' ?>">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/plants') ?>"
                        class="nav-link <?= (strpos($current_uri, 'admin/plants') !== false) ? 'active' : 'text-white' ?>">
                        Kelola Tanaman
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/users') ?>"
                        class="nav-link <?= (strpos($current_uri, 'admin/users') !== false) ? 'active' : 'text-white' ?>">
                        Kelola User
                    </a>
                </li>
            </ul>
            <hr>
            <a href="<?= base_url('logout') ?>" class="btn btn-danger">Logout</a>
        </div>

        <div class="w-100 p-4">
            <?= $this->renderSection('content') ?>
        </div>

    </div>

    <script>
        // Fungsi untuk menampilkan preview gambar yang dipilih
        function previewImage() {
            // Ambil elemen input file
            const gambarInput = document.querySelector('#gambar');
            // Ambil elemen img untuk preview
            const imagePreview = document.querySelector('#image-preview');

            // Pastikan ada file yang dipilih
            if (gambarInput.files && gambarInput.files[0]) {
                // Buat objek FileReader
                const reader = new FileReader();

                // Saat file selesai dibaca
                reader.onload = function (e) {
                    // Tampilkan gambar di elemen preview
                    imagePreview.src = e.target.result;
                    // Buat elemen preview terlihat
                    imagePreview.style.display = 'block';
                }

                // Baca file sebagai Data URL
                reader.readAsDataURL(gambarInput.files[0]);
            }
        }
    </script>
</body>

</html>