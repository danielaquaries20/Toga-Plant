<?= $this->extend('admin/template/layout') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">Edit Data Tanaman</h1>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('admin/plants/update/' . $tanaman['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <h5 class="mt-4">Data Tanaman</h5>

            <div class="mb-3">
                <label for="nama_tanaman" class="form-label">Nama Tanaman</label>
                <input type="text" class="form-control" name="nama_tanaman"
                    value="<?= esc($tanaman['nama_tanaman']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="nama_ilmiah" class="form-label">Nama Ilmiah</label>
                <input type="text" class="form-control" name="nama_ilmiah"
                    value="<?= esc($tanaman['nama_ilmiah']) ?>">
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <!-- Editor container -->
                <div id="editor" style="height: 200px; background: #fff; border: 1px solid #ddd;"></div>
                <input type="hidden" name="deskripsi" id="deskripsi" value="<?= esc($tanaman['deskripsi'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Link Tambahan</label>
                <div id="link-container">
                </div>
                <button type="button" id="add-link" class="btn btn-outline-primary btn-sm">+ Tambah Link</button>
            </div>

            <hr>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Tanaman</label>
                <input type="file" class="form-control" name="gambar" id="gambar" onchange="previewImage()">
                <img id="image-preview" class="mt-2" style="display: none; height: 150px; object-fit: cover;">
            </div>

            <?php if (!empty($tanaman['gambar'])): ?>
                <div class="mt-2">
                    <p>Gambar saat ini:</p>
                    <img src="<?= base_url('uploads/asset/images-upload/' . $tanaman['gambar']) ?>"
                        alt="<?= esc($tanaman['nama_tanaman']) ?>" height="100">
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

    // Jika sudah ada deskripsi sebelumnya, isi ke editor
    const existingDesc = <?= json_encode($tanaman['deskripsi'] ?? '') ?>;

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

    // --- Link Tambahan ---
    const linkContainer = document.getElementById('link-container');
    const addLinkBtn = document.getElementById('add-link');

    const existingLinks = <?= $tanaman['link_tambahan'] ? $tanaman['link_tambahan'] : '[]' ?>;


    function addLinkField(value = '') {
        const totalLinks = linkContainer.querySelectorAll('.input-group').length;
        if (totalLinks < 3) {
            const div = document.createElement('div');
            div.classList.add('input-group', 'mb-2');
            div.innerHTML = `
                <input type="text" class="form-control" name="links[]" placeholder="Masukkan link tambahan..." value="${value}">
                <button type="button" class="btn btn-danger remove-link">Hapus</button>
            `;
            linkContainer.appendChild(div);
            updateButtonVisibility();
        }
    }

    function updateButtonVisibility() {
        const inputGroups = linkContainer.querySelectorAll('.input-group');
        const removeButtons = linkContainer.querySelectorAll('.remove-link');
        addLinkBtn.style.display = inputGroups.length < 3 ? 'inline-block' : 'none';
        if (removeButtons.length === 1) {
            removeButtons[0].style.display = 'none';
        } else {
            removeButtons.forEach(btn => btn.style.display = 'inline-block');
        }
    }

    addLinkBtn.addEventListener('click', function () {
        addLinkField();
    });

    linkContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-link')) {
            e.target.closest('.input-group').remove();
            updateButtonVisibility();
        }
    });

    // --- Inisialisasi ---
    if (existingLinks.length > 0) {
        existingLinks.forEach(link => addLinkField(link));
    } else {
        addLinkField('');
    }

    updateButtonVisibility();
</script>

<?= $this->endSection() ?>
