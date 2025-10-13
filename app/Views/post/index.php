<?= $this->extend('dashboard/templates/dashboard_layout') ?>

<?= $this->section('content') ?>

<article class="post">
  <div class="post-header">
    <div class="post-avatar">P1</div>
    <div class="post-user">Pengguna1</div>
  </div>
  <img class="post-image" src="https://source.unsplash.com/400x280/?jahe,herbal" alt="Jahe">
  <div class="post-caption">🌱 Jahe segar dari taman toga saya! #TamanToga #Jahe</div>
  <div class="post-actions">
    <button class="action-btn liked">
      <svg class="action-icon" viewBox="0 0 24 24">
        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 
      12.28 2 8.5 2 5.42 4.42 3 7.5 
      3c1.74 0 3.41.81 4.5 2.09C13.09 
      3.81 14.76 3 16.5 3 19.58 3 
      22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 
      11.54L12 21.35z" />
      </svg>
      <span>Suka</span>
    </button>
    <button class="action-btn">
      <svg class="action-icon" viewBox="0 0 24 24">
        <path d="M20 2H4c-1.1 0-1.99.9-1.99 
      2L2 22l4-4h14c1.1 0 2-.9 
      2-2V4c0-1.1-.9-2-2-2zm-2 
      12H6v-2h12v2z" />
      </svg>
      <span>Komentar</span>
    </button>
  </div>
</article>

<?= $this->endSection() ?>