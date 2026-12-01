<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  die("⛔ Tu dois être connecté pour modifier ton avatar.");
}

require_once(__DIR__ . '/includes/db.php');

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        // Crée le dossier uploads s'il n'existe pas
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        // Renomme le fichier pour éviter les conflits
        $extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $fileName = 'avatar_' . $userId . '_' . time() . '.' . $extension;
        $targetPath = "uploads/" . $fileName;

        // Déplace le fichier
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
            // Met à jour la base
            $stmt = $pdo->prepare("UPDATE utilisateur SET avatar = ? WHERE id = ?");
            $stmt->execute([$fileName, $userId]);

            // Redirection vers le compte
            header("Location: account.php?avatar=ok");
            exit;
        } else {
            echo "<p style='color:red'>❌ Impossible de déplacer le fichier.</p>";
        }
    } else {
        echo "<p style='color:red'>❌ Erreur lors de l’upload.</p>";
    }
}
?>

<h2>Uploader un avatar</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Choisir une image :</label>
    <input type="file" name="avatar" accept="image/*" required><br><br>

    <button type="submit">Envoyer</button>
</form>
