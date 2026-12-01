<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  die("⛔ Accès réservé à l’admin.");
}

// Ajouter une nouvelle question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['question'], $_POST['answer'])) {
  $q = trim($_POST['question']);
  $a = trim($_POST['answer']);
  if ($q && $a) {
    $stmt = $pdo->prepare("INSERT INTO captcha_questions (question, answer) VALUES (?, ?)");
    $stmt->execute([$q, $a]);
    $message = "✅ Question ajoutée.";
  }
}

// Supprimer une question
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $pdo->prepare("DELETE FROM captcha_questions WHERE id = ?")->execute([$id]);
  $message = "🗑️ Question supprimée.";
}

$stmt = $pdo->query("SELECT * FROM captcha_questions ORDER BY id DESC");
$questions = $stmt->fetchAll();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title>Admin — Captcha FWA</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <div class="brand"><h1>FWA Admin</h1></div>
      <div class="menu">
        <a href="admin-newsletter.php">Newsletter</a>
        <a href="admin-captcha.php">Captcha</a>
        <a href="index.php">Retour au site</a>
      </div>
    </div>
    <div class="content">
      <h2>🧩 Questions Captcha</h2>

      <?php if (isset($message)): ?>
        <p style="color:lime"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>

      <form method="POST" class="panel mt16">
        <h3>➕ Ajouter une question</h3>
        <div class="row">
          <input type="text" name="question" class="input" placeholder="Question" required>
          <input type="text" name="answer" class="input" placeholder="Réponse" required>
          <button type="submit" class="btn">Ajouter</button>
        </div>
      </form>

      <div class="panel mt22">
        <h3>📋 Liste des questions</h3>
        <div class="table-like">
          <div><strong>Question</strong> — <strong>Réponse</strong> — <strong>Action</strong></div>
          <?php foreach ($questions as $q): ?>
            <div>
              <?= htmlspecialchars($q['question']) ?> — <?= htmlspecialchars($q['answer']) ?>
              — <a href="?delete=<?= $q['id'] ?>" style="color:red" onclick="return confirm('Supprimer cette question ?')">Supprimer</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
