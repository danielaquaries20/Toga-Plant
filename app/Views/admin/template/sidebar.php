<?php $current_uri = uri_string(); ?>
<div class="sidebar">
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
            <a href="<?= base_url('admin/contribute') ?>"
                class="nav-link <?= (strpos($current_uri, 'admin/contribute') !== false) ? 'active' : 'text-white' ?>">
                Kelola Kontribusi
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
    <a href="<?= base_url('logout') ?>" class="btn btn-danger mt-auto">Logout</a>
</div>