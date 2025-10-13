<?= $this->extend('admin/template/layout') ?>

<?= $this->section('content') ?>


<h1 class="mb-4">Tambah Data Kontribusi Baru</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/contribute/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <h5 class="mt-4">Data Kontribusi</h5>
            <div class="mb-3">
                <label for="nama_kontributor" class="form-label">Nama Kontributor</label>
                <input type="text" class="form-control" placeholder="Contoh: John Doe" name="nama_kontributor" required>
            </div>
            <div class="mb-3">
                <label for="barang_yang_dibawa" class="form-label">Barang yang dibawa</label>
                <input type="text" class="form-control" placeholder="Contoh: Bunga Matahari" name="barang_yang_dibawa" id="barang_yang_dibawa">
                
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="isTanaman" name="isTanaman">
                    <label class="form-check-label" for="isTanaman">
                        Barang ini adalah tanaman
                    </label>
                </div>
            </div>

            <hr>

            <!-- Deskripsi (QuillJS Editor) -->
            <h5 class="mt-4">Deskripsi Kontribusi</h5>
            <div class="mb-3">
                <div id="editor" style="height: 200px; background-color: white;"></div>
                <input type="hidden" name="deskripsi" id="konten">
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
        placeholder: 'Tulis deskripsi aktivitas di sini...',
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
</script>

<?= $this->endSection() ?>
