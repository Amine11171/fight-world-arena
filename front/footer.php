<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-section">
        <h4>📌 Liens utiles</h4>
        <ul>
          <li><a href="index.php">Accueil</a></li>
          <li><a href="evenements.php">Événements</a></li>
          <li><a href="acheter.php">Acheter un billet</a></li>
          <li><a href="newsletter.php">Newsletter</a></li>
          <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
            <li><a href="admin-dashboard.php">Admin</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="footer-section">
        <h4>📣 Suis-nous</h4>
        <ul>
          <li><a href="#">Instagram</a></li>
          <li><a href="#">TikTok</a></li>
          <li><a href="#">YouTube</a></li>
          <li><a href="#">Twitter / X</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>📬 Contact</h4>
        <p>Email : contact@fwa.com</p>
        <p>Adresse : Fight World Arena, Paris</p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> Fight World Arena. Tous droits réservés.</p>
    </div>
  </div>
</footer>
