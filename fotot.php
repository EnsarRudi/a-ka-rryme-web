<?php require 'autoret.php'; ?>
<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fotot - A ka rrymë?</title>
  <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
</head>
<body>
  <main class="faqja">
    <a class="kthehu" href="index.php">← Të gjitha qytetet</a>

    <section class="historiku autoret">
      <h2>Kush i ka bërë fotot</h2>
      <ul>
        <?php foreach ($autoret as [$emri, $autori, $licenca, $linkuLicences, $linkuFotos]): ?>
          <li><a href="<?= $linkuFotos ?>"><?= $emri ?></a> <span><?= $autori ?></span> <a class="licenca" href="<?= $linkuLicences ?>"><?= $licenca ?></a></li>
        <?php endforeach; ?>
      </ul>
      <p class="shpjegimi">Fotot janë nga Wikimedia Commons dhe janë prerë.</p>
    </section>
  </main>

  <?php require 'footer.php'; ?>
</body>
</html>
