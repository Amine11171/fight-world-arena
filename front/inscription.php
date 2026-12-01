<?php
session_start();
require_once(__DIR__ . '/includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $pays = trim($_POST['pays']);
    $ville = trim($_POST['ville']);
    $date_naissance = $_POST['date_naissance'];
    $captcha_reponse = strtolower(trim($_POST['captcha_reponse']));
    $captcha_id = $_SESSION['captcha_id'] ?? null;

    // Vérification CAPTCHA
    $stmt = $pdo->prepare("SELECT reponse FROM captcha_questions WHERE id = ?");
    $stmt->execute([$captcha_id]);
    $bonne_reponse = strtolower($stmt->fetchColumn());

    if ($captcha_reponse !== $bonne_reponse) {
        die("<p style='color:red;'>⛔ Mauvaise réponse à la question de sécurité.</p>");
    }

    // Vérification email unique
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE mail = ?");
    $stmt->execute([$mail]);
    if ($stmt->fetchColumn() > 0) {
        die("<p style='color:red;'>⛔ Cet email est déjà utilisé.</p>");
    }

    // Hash du mot de passe
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Gestion de l'avatar
    $avatar = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $avatar = 'avatar_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $avatar);
    }

    // Insertion en base
    $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, mail, mot_de_passe, pays, ville, date_naissance, avatar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $mail, $hash, $pays, $ville, $date_naissance, $avatar]);

    // Connexion automatique
    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['user_mail'] = $mail;

    header("Location: account.php?inscription=ok");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription — FWA</title>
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
      max-width: 500px;
      margin: 60px auto;
    }
    form h2 {
      text-align: center;
      color: #ff0000;
      margin-bottom: 25px;
      font-size: 1.8em;
    }
    form input,
    form button {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 15px;
      border: none;
      border-radius: 4px;
      font-size: 1em;
      box-sizing: border-box;
    }
    form input {
      background-color: #2a2a2a;
      color: #fff;
      border: 1px solid #444;
    }
    form input:focus {
      outline: none;
      border-color: #ff0000;
      box-shadow: 0 0 5px rgba(255, 0, 0, 0.5);
    }
    form button {
      background-color: #ff0000;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    form button:hover {
      background-color: #cc0000;
    }
    form label {
      font-weight: bold;
      margin-bottom: 5px;
      display: block;
      color: #ccc;
    }
    form strong {
      display: block;
      margin-bottom: 10px;
      color: #ff4444;
    }
  </style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
  <h2>Inscription</h2>

  <label for="nom">Nom</label>
  <input type="text" name="nom" id="nom" required>

  <label for="prenom">Prénom</label>
  <input type="text" name="prenom" id="prenom" required>

  <label for="mail">Email</label>
  <input type="email" name="mail" id="mail" required>

  <label for="mot_de_passe">Mot de passe</label>
  <input type="password" name="mot_de_passe" id="mot_de_passe" required>

  <label for="avatar">Avatar (optionnel)</label>
  <input type="file" name="avatar" id="avatar" accept="image/*">

  <label for="pays">Pays</label>
  <input type="text" name="pays" id="pays" required>

  <label for="ville">Ville</label>
  <input type="text" name="ville" id="ville" required>

  <label for="date_naissance">Date de naissance</label>
  <input type="date" name="date_naissance" id="date_naissance" required>

  <!-- CAPTCHA -->
  <label>Question de sécurité :</label>
  <?php
    $captcha = $pdo->query("SELECT * FROM captcha_questions ORDER BY RAND() LIMIT 1")->fetch();
    $_SESSION['captcha_id'] = $captcha['id'];
    echo "<strong>" . htmlspecialchars($captcha['question']) . "</strong>";
  ?>
  <input type="text" name="captcha_reponse" placeholder="Ta réponse" required>

  <button type="submit">S’inscrire</button>
</form>

</body>
</html>
