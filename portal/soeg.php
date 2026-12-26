<?php
/* =========================================================================
   Portalen · søgesiden
   Viser alt, der er lagt op i mappen filer/, med søgning og filtre.
   Siden bygges ud fra data/indeks.json, som opdateres hver gang en fil
   lægges op eller slettes. Siden tager også imod søgeordene til
   statistikken (POST soeg og antal).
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
$fs = forside_indstillinger();

$fod = 'Søgesiden opdateres af sig selv, når der lægges nye filer op. '
     . 'Alle filer virker også uden internet, hvis du gemmer dem på din egen computer.';
if ($fs['sbtv_url'] !== '') {
    $fod .= '<br>Leder du efter historier fra foreningerne? <a href="' . h($fs['sbtv_url']) . '">'
          . h($fs['sbtv_tekst'] !== '' ? $fs['sbtv_tekst'] : 'Gå til den fælles søgeportal') . '</a>';
}
$fod .= '<br><a href="upload.php">Log ind</a>';

header('Content-Type: text/html; charset=utf-8');
header('Referrer-Policy: same-origin');
echo byg_soegeside(
    array_values($indeks['poster']),
    'Søg i portalen',
    $ind['titel'],
    'filer/',
    (int)$indeks['opdateret'],
    $fod,
    /* Båndet øverst med portalens navn. Findes kun online. */
    portal_baand(true),
    'vis.php'
);
