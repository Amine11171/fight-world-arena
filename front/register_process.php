<?php
session_start();
require_once 'include/db.php';

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$userAnswer = strtolower(trim($_POST['captcha_user']));
$correctAnswer = $_SESSION['captcha_answer'] ?? '';

if ($userAnswer !== $correctAnswer) {
    die("Captcha incorrect. Veuillez réessayer.");
}
unset($_SESSION['captcha_answer']);

// Hash du mot de passe
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insertion en base (table utilisateur)
$stmt = $pdo->prepare("INSERT INTO utilisateur (mail, mot_de_passe) VALUES (?, ?)");
$stmt->execute([$email, $hashedPassword]);

echo "✅ Inscription réussie ! Vous pouvez maintenant vous connecter.";
