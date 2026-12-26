<?php
/* =========================================================================
   Portalen · en tilfældig fil
   tilfaeldig.php                  en tilfældig fil fra hele portalen
   tilfaeldig.php?type=Image       kun én slags (Text, Image, Sound, MovingImage …)
   Siden vælger en fil og sender straks videre gennem vis.php, så klikket
   tælles i statistikken, og filens Hjem-knap fører tilbage til søgesiden.
   Kun filer, der står i søgeindekset, kan vælges, så siden kan ikke bruges
   til at sende folk videre til fremmede adresser.
   ========================================================================= */

require __DIR__ . '/faelles.php';

/* Hvert tryk skal give en ny historie, så intet må gemmes undervejs. */
header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');
header('X-Robots-Tag: noindex, nofollow');

$type = trim((string)($_GET['type'] ?? ''));
if (!preg_match('/^[A-Za-z]{1,30}$/', $type)) $type = '';

/* Søgesiden: her ender man, hvis der ingen filer er, og hertil fører filens Hjem-knap. */
$soeg = 'soeg.php';

$kandidater = [];
foreach (hent_indeks()['poster'] as $navn => $p) {
    if (!is_array($p)) continue;
    if ($type !== '' && strcasecmp(trim((string)($p['type'] ?? '')), $type) !== 0) continue;
    /* Henvisninger uden en almindelig webadresse kan ikke åbnes. */
    $link = (string)($p['link'] ?? '');
    if ($link !== '' && !preg_match('#^https?://#i', $link)) continue;
    $kandidater[] = (string)$navn;
}

if (!$kandidater) {
    header('Location: ' . $soeg, true, 302);
    exit;
}

$valgt = $kandidater[random_int(0, count($kandidater) - 1)];

/* Hjem-adressen skal være en sti på samme websted, fx /over/projekt/soeg.php.
   Den regnes ud, hver gang siden åbnes, så mappen kan flyttes. */
$mappe = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
$hjem = $mappe . '/' . $soeg;

header('Location: vis.php?f=' . rawurlencode($valgt) . '&hjem=' . rawurlencode($hjem), true, 302);
