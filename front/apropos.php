<?php
session_start();
$page_title = "À propos — MMA Pulse";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= htmlspecialchars($page_title) ?></title>
  <link rel="stylesheet" href="assets/front.css">
</head>
<body>

<!-- Barre de menu -->
<nav class="main-nav">
  <a href="index.php">🏠 Accueil</a>
  <a href="actus.php">📰 Actus</a>
  <a href="boutique.php">🛍️ Boutique</a>
  <a href="classements.php">📊 Classements</a>
  <a href="videos.php">🎥 Vidéos</a>
  <a href="combattants.php">🥋 Combattants</a>
  <a href="apropos.php">📘 À propos</a>
</nav>

<!-- HEADER -->
<header class="site-header">
  <div class="container">
    <div class="nav-wrap">
      <div class="brand">
        <img src="assets/logo.jpg" alt="Logo MMA Pulse" width="64" height="64">
        <h1>MMA Pulse</h1>
      </div>
      <div class="actions">
        <?php if (!isset($_SESSION['user_id'])): ?>
          <a class="btn btn-dark" href="login.php">Connexion</a>
          <a class="btn btn-accent" href="inscription.php">Inscription</a>
        <?php else: ?>
          <span style="color:white; margin-right:10px;">👋 <?= htmlspecialchars($_SESSION['user_mail']) ?></span>
          <a class="btn btn-dark" href="account.php">Mon compte</a>
          <a class="btn btn-dark" href="logout.php">Déconnexion</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>

<main class="container section">
  <h2>📘 À propos de MMA Pulse</h2>
  <div class="card" style="padding:24px; margin-top:20px;">
    <p>FWA est une plateforme dédiée aux passionnés de MMA. Notre mission : offrir une couverture complète des événements, des combattants, des résultats et des coulisses du monde du combat.</p>

    <p>Nous suivons les organisations majeures comme l’UFC, le Bellator, le PFL, ARES et bien d’autres. Interviews, analyses, highlights, classements, billetterie… tout est là pour vivre le MMA à fond.</p>

    <p>Le site est mis à jour régulièrement par une équipe de fans, pour les fans. Si tu veux contribuer, proposer un article ou rejoindre le projet, contacte-nous via la section “Mentions légales”.</p>

    <p style="margin-top:20px;"><strong>Respect, intensité, passion — bienvenue dans l’arène.</strong></p>
  </div>
</main>

<!-- FOOTER -->
<footer class="container site-footer">
  © MMA Pulse • Mentions légales • Contact
</footer>
</body>
</html>
