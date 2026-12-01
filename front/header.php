<?php
session_start();
?>

<header class="site-header">
  <div class="container">
    <div class="logo">
      <a href="index.php">🏟️ Fight World Arena</a>
    </div>

    <nav class="main-nav">
      <a href="index.php">Accueil</a>
      <a href="evenements.php">Événements</a>
      <a href="acheter.php">Acheter un billet</a>
      <a href="mes-achats.php">Mes billets</a>
      <a href="newsletter.php">Newsletter</a>

      <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
        <a href="admin-dashboard.php" class="admin-link">🛠️ Admin</a>
      <?php endif; ?>

      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="btn btn-dark">Déconnexion</a>
      <?php else: ?>
        <a href="connexion.php" class="btn btn-accent">Connexion</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
