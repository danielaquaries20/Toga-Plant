<?= $this->extend('admin/template/layout') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">Dashboard Admin</h1>
<p class="lead">Selamat datang, Admin! Berikut adalah ringkasan dari website Toga Plant.</p>

<div class="row mt-4 g-4">
    <div class="col-md-4">
        <div class="card stat-card p-3 text-center">
            <h3>150</h3>
            <p class="text-muted mb-0">Total Pengguna</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3 text-center">
            <h3>25</h3>
            <p class="text-muted mb-0">Total Tanaman</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3 text-center">
            <h3>78</h3>
            <p class="text-muted mb-0">Total Postingan</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>