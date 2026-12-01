<?php
require __DIR__ . '/data.php';
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>FWA Admin</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="layout">
  <?php include __DIR__ . '/header.php'; ?>

  <main class="content">
    <div class="topbar">
      <h2 class="mt0">Tableau de bord</h2>
      <a class="btn" href="#">+ Nouvel article</a>
    </div>

    <section class="grid3">
      <?php foreach ($kpis as $k): ?>
        <div class="kpi">
          <div class="label"><?= htmlspecialchars($k['label']) ?></div>
          <div class="value"><?= htmlspecialchars($k['value']) ?></div>
          <div class="tr"><span class="pill"><?= htmlspecialchars($k['delta']) ?></span></div>
        </div>
      <?php endforeach; ?>
    </section>

    <section class="right">
      <div class="panel">
        <h3 class="mt0">Brouillons en attente</h3>
        <div class="table-like">
          <?php foreach ($drafts as $d): ?>
            <div>• <?= htmlspecialchars($d) ?></div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="panel">
        <h3 class="mt0">Publication</h3>
        <div class="table-like">
          <div>Date/heure — <?= htmlspecialchars($publish['datetime']) ?></div>
          <div><?= htmlspecialchars($publish['push']) ?></div>
        </div>
        <div class="tr mt16">
          <a class="btn" href="#">Programmer</a>
        </div>
      </div>
    </section>

    <section class="right mt22">
      <div class="panel">
        <h3 class="mt0">Nouvel article — rapide</h3>
        <div class="row"><input class="input" placeholder="Titre de l’article"></div>
        <div class="row mt10"><textarea class="textarea" placeholder="Intro / chapeau…"></textarea></div>
        <div class="row gap10 mt10">
          <div class="image-slot">+</div>
          <div class="image-slot">+</div>
          <div class="image-slot">+</div>
        </div>
      </div>

      <div class="panel">
        <h3 class="mt0">Modération — <?= count($moderation) ?> en attente</h3>
        <div class="table-like">
          <?php foreach ($moderation as $m): ?>
            <div>• <?= htmlspecialchars($m) ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
</div>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
