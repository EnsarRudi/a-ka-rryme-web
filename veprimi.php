<?php
// Ketu vjen klikimi i butonit "Me iku rryma" ose "U kthye rryma"
require 'db.php';

$lagjjaId = (int) ($_POST['lagjja_id'] ?? 0);
$veprimi = $_POST['veprimi'] ?? '';

if ($veprimi === 'iku') {
    // Ruhet vetem nese lagjja ekziston dhe s'ka tashme nje nderprerje te hapur
    $stmt = $pdo->prepare(
        'INSERT INTO nderprerjet (lagjja_id, fillimi)
         SELECT id, NOW() FROM lagjet
         WHERE id = ? AND id NOT IN (SELECT lagjja_id FROM nderprerjet WHERE mbarimi IS NULL)'
    );
    $stmt->execute([$lagjjaId]);
} elseif ($veprimi === 'ukthye') {
    $stmt = $pdo->prepare('UPDATE nderprerjet SET mbarimi = NOW() WHERE lagjja_id = ? AND mbarimi IS NULL');
    $stmt->execute([$lagjjaId]);
}

// Kthehet aty ku ishte: te faqja e lagjes ose te faqja e qytetit
header('Location: ' . (isset($_POST['nga_lagjja']) ? "lagjja.php?id=$lagjjaId" : 'qyteti.php?id=' . (int) ($_POST['qyteti_id'] ?? 0)));
