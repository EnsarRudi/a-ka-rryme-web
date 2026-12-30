<?php
require 'db.php';
require 'foto.php';

// 1. Cila lagje? Numri vjen nga linku: lagjja.php?id=2
$stmt = $pdo->prepare(
    'SELECT l.id, l.emri, q.id AS qyteti_id, q.emri AS qyteti
     FROM lagjet l JOIN qytetet q ON q.id = l.qyteti_id
     WHERE l.id = ?'
);
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$lagjja = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lagjja) {
    header('Location: index.php');
    exit;
}

// 2. Krejt nderprerjet e kesaj lagjeje, me e reja e para
$stmt = $pdo->prepare(
    'SELECT fillimi, mbarimi, TIMESTAMPDIFF(MINUTE, fillimi, COALESCE(mbarimi, NOW())) AS minuta
     FROM nderprerjet WHERE lagjja_id = ? ORDER BY fillimi DESC, id DESC'
);
$stmt->execute([$lagjja['id']]);
$nderprerjet = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ka rryme kur asnje nderprerje s'eshte ende e hapur
$eHapur = null;
foreach ($nderprerjet as $n) {
    if ($n['mbarimi'] === null) {
        $eHapur = $n;
    }
}
$kaRryme = $eHapur === null;
$minutat = array_map('intval', array_column($nderprerjet, 'minuta'));
$emri = htmlspecialchars($lagjja['emri']);
$qyteti = htmlspecialchars($lagjja['qyteti']);

// 3. Shtate ditet e fundit: per secilen dite, ku ne ate dite s'ka pasur rryme
$tani = strtotime($pdo->query('SELECT NOW()')->fetchColumn());
$emratEDiteve = ['E diel', 'E hënë', 'E martë', 'E mërkurë', 'E enjte', 'E premte', 'E shtunë'];
$ditet = [];

for ($i = 0; $i < 7; $i++) {
    $filloi = strtotime("-$i day", strtotime('today', $tani));
    $mbaroi = strtotime('+1 day', $filloi);
    $pjeset = [];
    $sekonda = 0;

    foreach ($nderprerjet as $n) {
        // Nderprerja pritet ne mesnate, qe secila dite ta marre pjesen e vet
        $prej = max($filloi, strtotime($n['fillimi']));
        $deri = min($mbaroi, $n['mbarimi'] ? strtotime($n['mbarimi']) : $tani);
        if ($deri > $prej) {
            $pjeset[] = [
                'majtas' => round(($prej - $filloi) / 864, 2),
                'gjeresia' => round(($deri - $prej) / 864, 2),
                'koha' => date('H:i', $prej) . ' - ' . date('H:i', $deri),
            ];
            $sekonda += $deri - $prej;
        }
    }

    $ditet[] = [
        'emri' => $i === 0 ? 'Sot' : ($i === 1 ? 'Dje' : $emratEDiteve[date('w', $filloi)]),
        'pjeset' => $pjeset,
        'minuta' => intdiv($sekonda, 60),
        'tani' => $i === 0 ? round(($tani - $filloi) / 864, 2) : 100,
    ];
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $emri ?>, <?= $qyteti ?> - A ka rrymë?</title>
  <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
</head>
<body>
  <main class="faqja">
    <a class="kthehu" href="qyteti.php?id=<?= $lagjja['qyteti_id'] ?>">← <?= $qyteti ?></a>

    <form method="POST" action="veprimi.php" class="kryesorja <?= $kaRryme ? 'ka' : 'ska' ?>">
      <?= fotoELagjes($lagjja['qyteti'], $lagjja['emri']) ?>

      <div class="permbajtja">
        <h1><?= $emri ?></h1>
        <p><?= $kaRryme ? 'Ka rrymë' : saKohePaRryme((int) $eHapur['minuta']) ?></p>

        <input type="hidden" name="lagjja_id" value="<?= $lagjja['id'] ?>">
        <input type="hidden" name="nga_lagjja" value="1">
        <?php if ($kaRryme): ?>
          <button name="veprimi" value="iku">Më iku rryma</button>
        <?php else: ?>
          <button name="veprimi" value="ukthye">U kthye rryma</button>
        <?php endif; ?>
      </div>
    </form>

    <?php if (count($nderprerjet) > 0): ?>
      <section class="numrat">
        <p><strong><?= count($nderprerjet) ?></strong> ndërprerje</p>
        <p><strong><?= kohezgjatja(array_sum($minutat)) ?></strong> pa rrymë gjithsej</p>
        <p><strong><?= kohezgjatja(max($minutat)) ?></strong> më e gjata</p>
      </section>
    <?php endif; ?>

    <section class="java">
      <h2>7 ditët e fundit</h2>
      <div class="oret"><span>00</span><span>06</span><span>12</span><span>18</span><span>24</span></div>
      <?php foreach ($ditet as $dita): ?>
        <div class="dita">
          <span class="emri"><?= $dita['emri'] ?></span>
          <div class="shiriti">
            <div class="kaluar" style="width: <?= $dita['tani'] ?>%"></div>
            <?php foreach ($dita['pjeset'] as $p): ?>
              <i style="left: <?= $p['majtas'] ?>%; width: <?= $p['gjeresia'] ?>%" title="<?= $p['koha'] ?>"></i>
            <?php endforeach; ?>
          </div>
          <span class="koha"><?= $dita['pjeset'] ? kohezgjatja($dita['minuta']) : '-' ?></span>
        </div>
      <?php endforeach; ?>
      <p class="shpjegimi"><i></i> pa rrymë, sipas lajmërimeve të banorëve</p>
    </section>

    <?php if (count($nderprerjet) > 0): ?>
      <section class="historiku">
        <h2>Ndërprerjet e fundit</h2>
        <ul>
          <?php foreach (array_slice($nderprerjet, 0, 5) as $n): ?>
            <li>
              <span><?= date('d.m.Y', strtotime($n['fillimi'])) ?></span>
              <span><?= date('H:i', strtotime($n['fillimi'])) ?> - <?= $n['mbarimi'] ? date('H:i', strtotime($n['mbarimi'])) : 'ende' ?></span>
              <strong><?= kohezgjatja((int) $n['minuta']) ?></strong>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
  </main>

  <?php require 'footer.php'; ?>
</body>
</html>
