<?php
// layout.php
session_start();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title><?= $page_title ?? 'Fight World Arena' ?></title>
  <link rel="stylesheet" href="../assets/front.css">
</head>
<body>

<?php include 'include/header.php'; ?>

<main class="container">
  <?php include $page_content; ?>
</main>

<?php include 'include/footer.php'; ?>

</body>
</html>
