<?php
session_start();
require_once(__DIR__ . '/includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $captcha_reponse = strtolower(trim($_POST['captcha_reponse'] ?? ''));
  $captcha_id = $_SESSION['captcha_newsletter_id'] ?? null;

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("⛔ Adresse email invalide.");
  }

  // Vérification CAPTCHA
  $stmt = $pdo->prepare("SELECT reponse FROM captcha_questions WHERE id = ?");
  $stmt->execute([$captcha_id]);
  $bonne_reponse = strtolower($stmt->fetchColumn());

  if ($captcha_reponse !== $bonne_reponse) {
    die("⛔ CAPTCHA incorrect. Réessaie.");
  }

  // Enregistrement en base
  $stmt = $pdo->prepare("INSERT INTO newsletter (email, date_inscription) VALUES (?, NOW())");
  $stmt->execute([$email]);

  // Envoi du mail
  $to = $email;
  $subject = "Merci pour ton inscription à la newsletter FWA";
  $message = "Bienvenue dans la Fight World Arena ! Tu recevras bientôt les dernières actus et combats.";
  $headers = "From: newsletter@fwa.com";

  mail($to, $subject, $message, $headers);

  echo "<div style='padding:20px; background:#222; color:#0f0; font-weight:bold; border-radius:10px;'>
  ✅ Merci pour ton inscription ! Tu recevras bientôt les actus de la Fight World Arena.
  </div>";
  echo "<p><a href='index.php' style='color:#0ff'>Retour à l’accueil</a></p>";
  exit;
}
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title>Newsletter FWA</title>
  <link rel="stylesheet" href="assets/front.css">
  <style>
    body {
      background-color: #121212;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }
    form {
      background-color: #1c1c1c;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
      max-width: 400px;
      margin: 60px auto;
    }
    form label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #ccc;
    }
    form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 4px;
      background-color: #2a2a2a;
      color: #fff;
      border: 1px solid #444;
    }
    form button {
      background-color: #ff0000;
      color: #fff;
      font-weight: bold;
      padding: 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    form button:hover {
      background-color: #cc0000;
    }
  </style>
</head>
<body>
  <div class="container">
    <form method="POST">
      <h2 style="text-align:center; color:#ff0000;">📬 Inscription à la newsletter</h2>

      <label for="email">Ton adresse email</label>
      <input type="email" name="email" id="email" required>

      <?php
        $captcha = $pdo->query("SELECT * FROM captcha_questions ORDER BY RAND() LIMIT 1")->fetch();
        $_SESSION['captcha_newsletter_id'] = $captcha['id'];
        echo "<label>Question de sécurité :</label>";
        echo "<strong>" . htmlspecialchars($captcha['question']) . "</strong>";
      ?>
      <input type="text" name="captcha_reponse" placeholder="Ta réponse" required>

      <button type="submit">S’inscrire</button>
    </form>
    <p style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#0ff;">Retour à l’accueil</a></p>
  </div>
</body>
</html>
