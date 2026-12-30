<?php
// "Bregu i Diellit" behet "bregu-i-diellit"
function emriFotos(string $emri): string
{
    $emri = strtr($emri, ['ë' => 'e', 'Ë' => 'e', 'ç' => 'c', 'Ç' => 'c']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($emri)), '-');
}

function foto(string $skedari): string
{
    // Pa skedar s'shfaqet asgje, qe te mos dale foto e gabuar
    return is_file(__DIR__ . '/' . $skedari) ? '<img class="foto" src="' . $skedari . '" alt="">' : '';
}

// foto/qytete/gjakova.jpg
function fotoEQytetit(string $qyteti): string
{
    return foto('foto/qytete/' . emriFotos($qyteti) . '.jpg');
}

// foto/prishtina-dardania.jpg
function fotoELagjes(string $qyteti, string $lagjja): string
{
    return foto('foto/' . emriFotos($qyteti) . '-' . emriFotos($lagjja) . '.jpg');
}

// Ne Prishtine shfaqen vetem lagjet qe kane foto
function shfaqetLagjja(string $qyteti, string $lagjja): bool
{
    return $qyteti !== 'Prishtina' || fotoELagjes($qyteti, $lagjja) !== '';
}

// 75 minuta behen "1 orë e 15 min"
function kohezgjatja(int $minuta): string
{
    if ($minuta < 1) {
        return 'më pak se 1 min';
    }
    if ($minuta < 60) {
        return "$minuta min";
    }
    $ore = intdiv($minuta, 60) . ' orë';
    return $minuta % 60 === 0 ? $ore : $ore . ' e ' . ($minuta % 60) . ' min';
}

function saKohePaRryme(int $minuta): string
{
    return $minuta < 1 ? 'Sapo iku rryma' : 'S\'ka rrymë, prej ' . kohezgjatja($minuta);
}

function saLagjePaRryme(int $numri): string
{
    if ($numri === 0) {
        return 'Ka rrymë';
    }
    return $numri === 1 ? '1 lagje pa rrymë' : "$numri lagje pa rrymë";
}
