<?php /* Sidebar + brand */ ?>
<aside class="sidebar">
  <div class="brand">
    <img src="../assets/img/logo.jpg" alt="FWA" width="56" height="56">
    <h1>FWA Admin</h1>
  </div>
  <nav class="menu" aria-label="Menu back-office">
    <?php foreach ($menu as $item): ?>
      <a href="#"><?= htmlspecialchars($item) ?></a>
    <?php endforeach; ?>
  </nav>
</aside>
