<?php
require 'db.php';
require 'foto.php';

// Qytetet dhe lagjet qe jane pa rryme tani
try {
    $qytetet = $pdo->query('SELECT id, emri FROM qytetet ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    $nderprerjet = $pdo->query(
        'SELECT q.id AS qyteti_id, q.emri AS qyteti, l.emri AS lagjja
         FROM nderprerjet n
         JOIN lagjet l ON l.id = n.lagjja_id
         JOIN qytetet q ON q.id = l.qyteti_id
         WHERE n.mbarimi IS NULL'
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Heren e pare tabela e qyteteve ende s'ekziston
    header('Location: instalo.php');
    exit;
}

// Sa lagje pa rryme ka secili qytet
$paRryme = [];
foreach ($nderprerjet as $n) {
    if (shfaqetLagjja($n['qyteti'], $n['lagjja'])) {
        $paRryme[$n['qyteti_id']] = ($paRryme[$n['qyteti_id']] ?? 0) + 1;
    }
}
$gjithsej = array_sum($paRryme);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>A ka rrymë?</title>
  <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
</head>
<body>
  <header>
    <div class="brenda">
      <div class="titulli">
        <h1>A ka rrymë?</h1>
        <p>Zgjidhe qytetin, gjeje lagjen dhe lajmëroji fqinjët me një klik.</p>
      </div>
      <p class="gjendja"><?= $gjithsej === 0 ? 'Askund s\'ka ndërprerje.' : saLagjePaRryme($gjithsej) . ' në Kosovë' ?></p>
    </div>
  </header>

  <main>
    <?php foreach ($qytetet as $qyteti): ?>
      <?php $numri = $paRryme[$qyteti['id']] ?? 0; ?>
      <a class="lagjja qyteti <?= $numri > 0 ? 'ska' : 'ka' ?>" href="qyteti.php?id=<?= $qyteti['id'] ?>">
        <?= fotoEQytetit($qyteti['emri']) ?>
        <div class="permbajtja">
          <h2><?= htmlspecialchars($qyteti['emri']) ?></h2>
          <p><?= saLagjePaRryme($numri) ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </main>

  <?php require 'footer.php'; ?>
</body>
</html>
