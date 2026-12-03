<?php
/* =========================================================================
   Skovapps · Søgeportal — indstillinger (EKSEMPEL)
   Kopiér denne fil til config.php på webhotellet, og ret i kopien.
   config.php skal ALDRIG lægges i repoet, fordi den indeholder adgangskoder.
   Dette er den eneste fil, du normalt skal rette i.
   ========================================================================= */

/* Superadmins. De kan alt, også oprette og lukke redaktører på admin-siden.
   Redaktører oprettes på admin-siden og står IKKE her.
   Format:  'brugernavn' => 'bcrypt-hash',
   Lav hashen med lav-hash.php (eller dit eget hash-værktøj, cost 12).
   Skriv brugernavne med små bogstaver. */
$BRUGERE = [
    // 'brugernavn' => '$2y$12$................................................',
    // 'kim'  => '$2y$12$................................................',
    // 'anne' => '$2y$12$................................................',
];

/* Hvem af brugerne ovenfor er superadmins? Skriv dem altid her.
   OBS: Tom liste = alle brugere ovenfor er superadmins.  Eksempel: $ADMINS = ['kim']; */
$ADMINS = [];

/* Overskrift og undertekst, indtil de bliver ændret på admin-siden. */
$STANDARD_TITEL      = 'Mine apps';
$STANDARD_UNDERTITEL = 'Poul Erik Løvskov';

/* Siden lav-hash.php laver hashes til brugerlisten. Den gemmer intet.
   Sæt til false, når alle brugere er oprettet. */
$TILLAD_HASH_SIDE = true;

/* Mappen til hjemmesidens projektsider (siden «Projekter»). Standard er mappen projekter/
   ved siden af søgeportalens mappe, fx public_html/projekter. Ret kun, hvis den ligger et andet sted.
   $PROJEKT_URL er adressen til mappen set fra søgeportalen. */
// $PROJEKT_MAPPE = __DIR__ . '/../projekter';
// $PROJEKT_URL   = '../projekter';
/* Hjemmesidens site.json, som også kan lægges op på siden «Projekter». Standard er roden af webhotellet. */
// $SITE_JSON     = __DIR__ . '/../site.json';

date_default_timezone_set('Europe/Copenhagen');
