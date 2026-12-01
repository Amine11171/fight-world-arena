<?php
session_start();
require_once 'include/db.php';

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM videos WHERE title LIKE ? OR description LIKE ? ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute(["%$search%", "%$search%"]);
$videos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>🎥 Vidéos — Fight World Arena</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/front.css"> <!-- adapte le chemin si besoin -->
</head>
<body>

<?php include 'header.php'; ?>

<main class="container section">
  <h2>🎥 Vidéos</h2>
  <p>Regarde les highlights, interviews, entraînements et moments forts du monde MMA.</p>

  <!-- Barre de recherche -->
  <form method="GET" action="video.php" class="search-bar">
    <input type="text" name="search" placeholder="Rechercher une vidéo..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-accent">🔍 Rechercher</button>
  </form>

  <!-- Navigation par catégorie -->
  <nav class="video-categories">
    <a href="#Highlights">🔥 Highlights</a>
    <a href="#Interview">🎤 Interviews</a>
    <a href="#Analyse">🧠 Analyses</a>
  </nav>

  <?php if ($search): ?>
    <h3>🔎 Résultats pour "<?= htmlspecialchars($search) ?>"</h3>
    <?php if (count($videos) === 0): ?>
      <p>Aucune vidéo trouvée.</p>
    <?php endif; ?>
  <?php endif; ?>

  <!-- Sections par catégorie -->
  <?php
  $categories = ['Highlights' => '🔥 Highlights', 'Interview' => '🎤 Interviews', 'Analyse' => '🧠 Analyses'];
  foreach ($categories as $cat => $label):
    $filtered = array_filter($videos, fn($v) => $v['category'] === $cat);
    if (count($filtered) > 0):
  ?>
    <section id="<?= $cat ?>">
      <h3><?= $label ?></h3>
      <?php foreach ($filtered as $video): ?>
        <div class="video-card">
          <h4><?= htmlspecialchars($video['title']) ?></h4>
          <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($video['youtube_id']) ?>" allowfullscreen></iframe>
          <p><?= htmlspecialchars($video['description']) ?></p>
          <a href="video-detail.php?id=<?= $video['id'] ?>" class="btn-actu">Voir la vidéo</a>
        </div>
      <?php endforeach; ?>
    </section>
  <?php
    endif;
  endforeach;
  ?>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
