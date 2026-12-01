<?php
session_start();
echo "<!-- SESSION: " . print_r($_SESSION, true) . " -->";
?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/data.php';
require __DIR__ . '/includes/db.php';
?>

// Titre de la page
$page_title = "FWA — Fight World Arena";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= htmlspecialchars($page_title) ?></title>
  <link rel="stylesheet" href="../assets/front.css">
</head>
<body>
  <!-- Barre de menu stylée -->
  <nav class="main-nav">
   <nav class="main-nav">
  <a href="actus.php">📰 Actus</a>
  <a href="boutique.php">🛍️ Boutique</a>
  <a href="classements.php">📊 Classements</a>
  <a href="videos.php">🎥 Vidéos</a>
  <a href="combattants.php">🥋 Combattants</a>
  <a href="apropos.php">📘 À propos</a>
</nav>

  </nav>
  <!-- HEADER -->
  <header class="site-header">
    <div class="container">
      <div class="nav-wrap">
        <div class="brand">
          <img src="assets/logo.jpg" alt="FWA" width="64" height="64">
          <h1>FWA — Fight World Arena</h1>
        </div>
        <nav class="nav" aria-label="Navigation principale">
          <a href="#">Actus</a>
          <a href="#">Événements</a>
          <a href="#">Résultats Live</a>
          <a href="#">Classements</a>
          <a href="#">Vidéos</a>
          <a href="#">Boutique</a>
        </nav>
        <div class="actions">
          <a class="btn btn-accent" href="#">S'abonner</a>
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

  <main>
     <?php if (isset($_GET['achat']) && $_GET['achat'] === 'ok'): ?>
       <div class="alert-success" style="background:#d4edda;padding:12px;border-radius:6px;margin-bottom:20px;">
        ✅ Ton billet a bien été acheté et ajouté à ton compte.
       </div>
      <?php endif; ?>
    <!-- HERO -->
    <section class="hero container">
      <?php if (isset($_SESSION['user_id'])): ?>
        <p style="color:green;">✅ Bienvenue <?= htmlspecialchars($_SESSION['user_mail']) ?> !</p>
      <?php endif; ?>
      <div class="hero-frame">
        <div class="hero-bg"></div>
        <div class="hero-card">
          <div class="chip chip-excl">Exclusif</div>
          <h2 class="hero-title"><?= htmlspecialchars($hero['title']) ?></h2>
          <p class="hero-sub"><?= htmlspecialchars($hero['subtitle']) ?></p>
          <div class="hero-ctas">
            <a class="btn btn-accent" href="#"><?= htmlspecialchars($hero['cta1']) ?></a>
            <a class="btn btn-dark" href="#"><?= htmlspecialchars($hero['cta2']) ?></a>
          </div>
        </div>
      </div>
    </section>

    <!-- TICKER -->
    <section class="ticker section container" aria-live="polite">
      <div class="line">
        <?php foreach ($ticker as $i => $item): ?>
          <?= htmlspecialchars($item) ?><?= $i < count($ticker)-1 ? ' • ' : '' ?>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- À LA UNE -->
    <section class="section container">
      <h2>À la une</h2>
      <div class="top-grid">
        <?php foreach ($top_news as $n): ?>
          <article class="card">
            <div class="thumb">
              <img src="assets/actus<?= $i+1 ?>.jpg" alt="<?= htmlspecialchars($n['title']) ?>">
              foreach ($top_news as $i => $n)
            </div>
            <div class="card-body">
              <h3><?= htmlspecialchars($n['title']) ?></h3>
              <p class="muted"><?= htmlspecialchars($n['excerpt']) ?></p>
              <div class="chips">
                <?php foreach ($n['tags'] as $j => $tag): ?>
                  <span class="chip <?= $j === 1 ? 'chip-alt' : '' ?>"><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- LIVE -->
    <section class="section container live">
      <h3 class="live-title">Résultats Live — Ce soir</h3>
      <div class="live-list">
        <?php foreach ($live as $line): ?>
          <div class="live-item"><?= htmlspecialchars($line) ?></div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ACTUS + SIDEBAR -->
    <section class="section container split">
      <div>
        <h2>Dernières actus</h2>
        <div class="news-grid">
          <?php foreach ($news as $n): ?>
            <article class="card news-card">
              <div class="thumb">
                <img src="assets/news<?= $i+1 ?>.jpg" alt="<?= htmlspecialchars($n['title']) ?>">
                foreach ($news as $i => $n)
              </div>
              <div class="card-body">
                <h3><?= htmlspecialchars($n['title']) ?></h3>
                <p class="muted"><?= htmlspecialchars($n['excerpt']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="section">
          <h2>Vidéos</h2>
          <div class="videos-row">
            <?php foreach ($videos as $v): ?>
              <article class="card video-card">
                <div class="thumb">
                  <img src="assets/video<?= $i+1 ?>.jpg" alt="<?= htmlspecialchars($v['title']) ?>">
                  foreach ($videos as $i => $v)
                </div>
                <div class="video-meta">
                  <h4><?= htmlspecialchars($v['title']) ?></h4>
                  <div class="muted"><?= htmlspecialchars($v['meta']) ?></div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <aside>
        <div class="widget">
          <h3 class="widget-title">Calendrier — prochains combats</h3>
          <ul class="list-plain">
            <?php foreach ($calendar as $c): ?>
              <li><img src="assets/calendar.jpg" width="20"> <?= htmlspecialchars($c['date']) ?> — <strong><?= htmlspecialchars($c['label']) ?></strong> — <?= htmlspecialchars($c['place']) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="widget" style="margin-top:20px">
          <h3 class="widget-title">Top 5 — Poids Légers</h3>
          <ol class="list-plain ordered">
           <?php
             $top = $pdo->query("SELECT nom, surnom, nationalite FROM fighter WHERE categorie = 'Lightweight' ORDER BY id LIMIT 5")->fetchAll();
             foreach ($top as $f):
            ?>
              <li><strong><?= htmlspecialchars($f['nom']) ?></strong> <em>(<?= htmlspecialchars($f['surnom']) ?>)</em> — <?= htmlspecialchars($f['nationalite']) ?></li>
            <?php endforeach; ?>
          </ol>
        </div>

        <div class="widget" style="margin-top:20px">
          <h3 class="widget-title">Newsletter</h3>
          <form class="newsletter" action="newsletter.php" method="POST">
            <input class="input" type="email" name="email" placeholder="Ton e-mail" required>
            <button class="btn btn-accent" type="submit">S’abonner</button>
          </form>
        </div>
      </aside>
    </section>

    <!-- SECTION BILLETS -->
    <section class="section container">
      <h2>Acheter un billet</h2>
      <?php
      $events = $pdo->query("SELECT * FROM evenement ORDER BY date ASC")->fetchAll();

      foreach ($events as $event):
        echo "<div class='card mb-3'>";
        echo "<h3>{$event['nom']} — {$event['date']}</h3>";
        echo "<p>{$event['lieu']}, {$event['ville']} ({$event['pays']})</p>";

        $stmtCombat = $pdo->prepare("SELECT * FROM combat WHERE id_evenement = ?");
        $stmtCombat->execute([$event['id']]);
        $combat = $stmtCombat->fetch();

        if ($combat) {
          $f1 = $pdo->query("SELECT nom FROM fighter WHERE id = {$combat['id_fighter1']}")->fetch();
          $f2 = $pdo->query("SELECT nom FROM fighter WHERE id = {$combat['id_fighter2']}")->fetch();

          echo "<p><a href='fighter.php?id={$combat['id_fighter1']}'>Voir fiche de {$f1['nom']}</a></p>";
          echo "<p><a href='fighter.php?id={$combat['id_fighter2']}'>Voir fiche de {$f2['nom']}</a></p>";
        }

        $stmt = $pdo->prepare("SELECT * FROM billet WHERE id_evenement = ?");
        $stmt->execute([$event['id']]);
        $billets = $stmt->fetchAll();

        if (!isset($_SESSION['user_id'])) {
          echo "<p style='color:red'>Tu dois être connecté pour acheter un billet.</p>";
        } else {
          echo "<form method='POST' action='acheter.php'>";
          echo "<input type='hidden' name='event_id' value='{$event['id']}'>";
          echo "<select name='billet_id' class='form-select mb-2'>";
          foreach ($billets as $b) {
            echo "<option value='{$b['id']}'>{$b['type']} — {$b['prix']}€ ({$b['quantite']} dispo)</option>";
          }
          echo "</select>";
          echo "<button type='submit' class='btn btn-danger'>Acheter</button>";
          echo "</form>";
        }

        echo "</div>";
      endforeach;
      ?>
    </section>

    <!-- COMPTE À REBOURS -->
    <?php $nextEvent = $pdo->query("SELECT * FROM evenement WHERE date >= CURDATE() ORDER BY date ASC LIMIT 1")->fetch(); ?>
    <?php if ($nextEvent): ?>
    <section class="section container">
      <h2>⏳ Prochain combat : <?= htmlspecialchars($nextEvent['nom']) ?> à <?= htmlspecialchars($nextEvent['lieu']) ?></h2>
      <p>Date : <?= htmlspecialchars($nextEvent['date']) ?> — <?= htmlspecialchars($nextEvent['ville']) ?>, <?= htmlspecialchars($nextEvent['pays']) ?></p>
      <div id="countdown" style="font-size:2em; font-weight:bold;"></div>
    </section>

    <script>
      const eventDate = new Date("<?= $nextEvent['date'] ?>T20:00:00");
      const countdown = document.getElementById("countdown");

      function updateCountdown() {
        const now = new Date();
        const diff = eventDate - now;
        if (diff <= 0) {
          countdown.textContent = "🔥 Le combat commence !";
          return;
        }
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const minutes = Math.floor((diff / (1000 * 60)) % 60);
        const seconds = Math.floor((diff / 1000) % 60);
        countdown.textContent = `${days}j ${hours}h ${minutes}m ${seconds}s`;
      }

      setInterval(updateCountdown, 1000);
      updateCountdown();
    </script>
    <?php endif; ?>
  </main>

  <footer class="container site-footer">
    © FWA — Fight World Arena • Mentions légales • Contact
  </footer>
</body>
</html>
