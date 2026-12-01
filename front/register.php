<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <link rel="stylesheet" href="../assets/front.css">
  <meta charset="UTF-8">
  <title>Inscription - FightZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
  <div class="container mt-5">
    <h1 class="text-center">Créer un compte</h1>
    <form method="POST" action="register_process.php" class="mt-4">
      <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <?php require_once 'include/captcha.php'; ?>
      </div>
      <button type="submit" class="btn btn-danger w-100">S'inscrire</button>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
