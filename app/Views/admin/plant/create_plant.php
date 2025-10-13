<?= $this->extend('admin/template/layout') ?>

<?= $this->section('content') ?>


<h1 class="mb-4">Tambah Data Tanaman Baru</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/plants/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <h5 class="mt-4">Data Tanaman</h5>
            <div class="mb-3">
                <label for="nama_tanaman" class="form-label">Nama Tanaman</label>
                <input type="text" class="form-control" name="nama_tanaman" required>
            </div>
            <div class="mb-3">
                <label for="nama_ilmiah" class="form-label">Nama Ilmiah</label>
                <input type="text" class="form-control" name="nama_ilmiah">
            </div>

            <hr>

            <!-- Deskripsi (QuillJS Editor) -->
            <h5 class="mt-4">Deskripsi Tanaman</h5>
            <div class="mb-3">
                <div id="editor" style="height: 200px; background-color: white;"></div>
                <input type="hidden" name="deskripsi" id="konten">
            </div>

            <hr>

            <!-- Link Tambahan Dinamis -->
           <div class="mb-3">
                <label class="form-label">Link Tambahan</label>
                <div id="link-container">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="links[]" placeholder="Masukkan link tambahan...">
                        <button type="button" class="btn btn-danger remove-link" style="display: none;">Hapus</button>
                    </div>
                </div>
                <button type="button" id="add-link" class="btn btn-outline-primary btn-sm">+ Tambah Link</button>
            </div>

            <hr>

            <!-- Upload Gambar -->
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Tanaman</label>
                <input type="file" class="form-control" name="gambar" id="gambar" onchange="previewImage()">
                <img id="image-preview" class="mt-2" style="display: none; height: 150px; object-fit: cover;">
            </div>

            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="<?= base_url('admin/plants') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    // --- Inisialisasi QuillJS ---
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Tulis deskripsi tanaman di sini...',
        modules: {
            toolbar: [
                [{ header: [1, 2, false] }],
                ['bold', 'italic', 'underline'],
                ['link', 'blockquote', 'code-block'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['clean']
            ]
        }
    });

    // Menyimpan isi Quill ke input hidden
    const kontenInput = document.querySelector('#konten');
    quill.on('text-change', function () {
        kontenInput.value = quill.root.innerHTML;
    });

    // --- Preview Gambar ---
    function previewImage() {
        const gambarInput = document.querySelector('#gambar');
        const imagePreview = document.querySelector('#image-preview');

        if (gambarInput.files && gambarInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(gambarInput.files[0]);
        }
    }

    // --- Tambah Link Dinamis (max 3) ---
// Elemen
const linkContainer = document.getElementById('link-container');
const addLinkBtn = document.getElementById('add-link');

// Tambah link baru
addLinkBtn.addEventListener('click', function () {
    const totalLinks = linkContainer.querySelectorAll('.input-group').length;

    if (totalLinks < 3) {
        const div = document.createElement('div');
        div.classList.add('input-group', 'mb-2');
        div.innerHTML = `
            <input type="text" class="form-control" name="links[]" placeholder="Masukan link tambahan...">
            <button type="button" class="btn btn-danger remove-link">Hapus</button>
        `;
        linkContainer.appendChild(div);
    }

    updateButtonVisibility();
});

// Hapus link
linkContainer.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-link')) {
        e.target.closest('.input-group').remove();
        updateButtonVisibility();
    }
});

// Update tombol “Tambah” dan “Hapus”
function updateButtonVisibility() {
    const inputGroups = linkContainer.querySelectorAll('.input-group');
    const removeButtons = linkContainer.querySelectorAll('.remove-link');

    // Tombol tambah muncul hanya jika jumlah input < 3
    addLinkBtn.style.display = inputGroups.length < 3 ? 'inline-block' : 'none';

    // Tombol hapus hanya tampil jika ada lebih dari 1 input
    if (removeButtons.length === 1) {
        removeButtons[0].style.display = 'none';
    } else {
        removeButtons.forEach(btn => btn.style.display = 'inline-block');
    }
}

// Inisialisasi awal
updateButtonVisibility();
</script>

<?= $this->endSection() ?>
