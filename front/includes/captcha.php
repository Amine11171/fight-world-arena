<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM captcha_questions ORDER BY RAND() LIMIT 1");
$captcha = $stmt->fetch();

if ($captcha) {
  $_SESSION['captcha_answer'] = strtolower(trim($captcha['reponse']));
  echo '<label for="captcha" class="form-label">' . htmlspecialchars($captcha['question']) . '</label>';
  echo '<input type="text" name="captcha_user" class="form-control" required>';
} else {
  echo '<p>⚠️ Aucune question captcha disponible.</p>';
}
?>