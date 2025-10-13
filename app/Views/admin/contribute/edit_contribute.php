<?= $this->extend('admin/template/layout') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">Edit Data Kontribusi</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/contribute/update/' . $contribute['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <h5 class="mt-4">Data Kontribusi</h5>

            <div class="mb-3">
                <label for="nama_kontributor" class="form-label">Nama Kontributor</label>
                <input type="text" class="form-control" name="nama_kontributor" placeholder="Contoh: John Doe"
                    value="<?= esc($contribute['nama_kontributor']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="barang_yang_dibawa" class="form-label">Barang yang dibawa</label>
                <input type="text" class="form-control" name="barang_yang_dibawa" placeholder="Contoh: Bunga Matahari"
                    value="<?= esc($contribute['barang_yang_dibawa']) ?>">

                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="isTanaman" name="isTanaman"
                        <?= !empty($contribute['id_tanaman']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isTanaman">
                        Barang ini adalah tanaman
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <!-- Editor container -->
                <div id="editor" style="height: 200px; background: #fff; border: 1px solid #ddd;"></div>
                <input type="hidden" name="deskripsi" id="deskripsi" value="<?= esc($contribute['deskripsi'] ?? '') ?>">
            </div>
            <hr>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Bukti</label>
                <input type="file" class="form-control" name="gambar" id="gambar" onchange="previewImage()">
                <img id="image-preview" class="mt-2" style="display: none; height: 150px; object-fit: cover;">
            </div>

            <?php if (!empty($contribute['gambar'])): ?>
                <div class="mt-2">
                    <p>Gambar saat ini:</p>
                    <img src="<?= base_url('uploads/asset/images-upload/' . $contribute['gambar_bukti']) ?>"
                        alt="<?= esc($contribute['nama_kontributor']) ?>" height="100">
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="<?= base_url('admin/plants') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<!-- QuillJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
    // Inisialisasi Quill dengan placeholder
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Tulis deskripsi contribute di sini...',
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

    // Jika sudah ada deskripsi sebelumnya, isi ke editor
    const existingDesc = <?= json_encode($contribute['deskripsi'] ?? '') ?>;

    // Masukkan ke dalam editor
    if (existingDesc) {
        quill.root.innerHTML = existingDesc;
    }
    // Update input hidden setiap kali ada perubahan di Quill
    quill.on('text-change', function() {
        document.getElementById('deskripsi').value = quill.root.innerHTML;
    });

    // Preview image
    function previewImage() {
        const input = document.getElementById('gambar');
        const preview = document.getElementById('image-preview');
        const file = input.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>

<?= $this->endSection() ?>
