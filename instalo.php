<?php
// E pergatit databazen nga database.sql. Mund te hapet sa here te duash, s'fshin asgje.
require 'db.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Lejohet vetem ne kompjuterin tend.');
}

foreach (explode(";\n", file_get_contents(__DIR__ . '/database.sql')) as $komanda) {
    if (trim($komanda) !== '') {
        $pdo->exec($komanda);
    }
}

header('Location: index.php');
