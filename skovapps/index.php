<?php
/* =========================================================================
   Skovapps · Søgeportal — søgesiden
   Viser alt, der er lagt op i mappen filer/. Siden bygges ud fra
   data/indeks.json, som opdateres hver gang en fil lægges op eller slettes.
   Siden tager også imod søgeordene til statistikken (POST soeg og antal).
   ========================================================================= */

require __DIR__ . '/faelles.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['soeg']) && is_string($_POST['soeg'])) {
        tael_soegning($_POST['soeg'], max(0, (int)($_POST['antal'] ?? 0)));
    }
    http_response_code(204);
    exit;
}
tael_besoeg('soeg');

$indeks = hent_indeks();
$ind = indstillinger();

header('Content-Type: text/html; charset=utf-8');
header('Referrer-Policy: same-origin');
echo byg_soegeside(
    array_values($indeks['poster']),
    $ind['titel'],
    $ind['undertitel'],
    'filer/',
    (int)$indeks['opdateret'],
    'Søgesiden opdateres af sig selv, når der lægges nye filer op. '
    . 'Hver app er én fil, som også virker uden internet, hvis du gemmer den på din egen computer. '
    . '<br><a href="upload.php">Log ind og læg filer op</a>',
    '',
    'vis.php'
);
