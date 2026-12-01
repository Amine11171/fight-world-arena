<?php
require_once 'include/db.php';


// Requête pour récupérer tous les utilisateurs
$stmt = $pdo->query("SELECT * FROM utilisateur");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/front.css">
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        img.avatar { border-radius: 50%; width: 50px; height: 50px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>Liste des utilisateurs</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Avatar</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['mail']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td>
                <?php
                $avatar = !empty($user['avatar']) ? "uploads/" . $user['avatar'] : "assets/default_avatar.png";
                ?>
                <img src="<?= htmlspecialchars($avatar) ?>" class="avatar" alt="Avatar">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
