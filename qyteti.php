<?php
require 'db.php';
require 'foto.php';

// 1. Cili qytet? Numri vjen nga linku: qyteti.php?id=4
$stmt = $pdo->prepare('SELECT id, emri FROM qytetet WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$qyteti = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$qyteti) {
    header('Location: index.php');
    exit;
}

// 2. Lagjet e ketij qyteti, ato pa rryme te parat
$stmt = $pdo->prepare(
    'SELECT l.id, l.emri, n.fillimi, TIMESTAMPDIFF(MINUTE, n.fillimi, NOW()) AS minuta
     FROM lagjet l
     LEFT JOIN nderprerjet n ON n.lagjja_id = l.id AND n.mbarimi IS NULL
     WHERE l.qyteti_id = ?
     ORDER BY n.fillimi IS NULL, l.emri'
);
$stmt->execute([$qyteti['id']]);
$lagjet = $stmt->fetchAll(PDO::FETCH_ASSOC);

$lagjet = array_filter($lagjet, fn($l) => shfaqetLagjja($qyteti['emri'], $l['emri']));

$paRryme = count(array_filter($lagjet, fn($l) => $l['fillimi'] !== null));
$emri = htmlspecialchars($qyteti['emri']);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $emri ?> - A ka rrymë?</title>
  <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
</head>
<body>
  <div class="brenda koka">
    <a class="kthehu" href="index.php">← Të gjitha qytetet</a>
    <div class="kryesorja <?= $paRryme > 0 ? 'ska' : 'ka' ?>">
      <?= fotoEQytetit($qyteti['emri']) ?>
      <div class="permbajtja">
        <h1><?= $emri ?></h1>
        <p><?= saLagjePaRryme($paRryme) ?></p>
      </div>
    </div>
  </div>

  <main>
    <?php foreach ($lagjet as $lagjja): ?>
      <?php $kaRryme = $lagjja['fillimi'] === null; ?>
      <form method="POST" action="veprimi.php" class="lagjja <?= $kaRryme ? 'ka' : 'ska' ?>">
        <?= fotoELagjes($qyteti['emri'], $lagjja['emri']) ?>

        <div class="permbajtja">
          <h2><a href="lagjja.php?id=<?= $lagjja['id'] ?>"><?= htmlspecialchars($lagjja['emri']) ?></a></h2>
          <p><?= $kaRryme ? 'Ka rrymë' : saKohePaRryme((int) $lagjja['minuta']) ?></p>

          <input type="hidden" name="lagjja_id" value="<?= $lagjja['id'] ?>">
          <input type="hidden" name="qyteti_id" value="<?= $qyteti['id'] ?>">
          <?php if ($kaRryme): ?>
            <button name="veprimi" value="iku">Më iku rryma</button>
          <?php else: ?>
            <button name="veprimi" value="ukthye">U kthye rryma</button>
          <?php endif; ?>
        </div>
      </form>
    <?php endforeach; ?>
  </main>

  <?php require 'footer.php'; ?>
</body>
</html>
