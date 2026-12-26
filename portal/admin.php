<?php
/* =========================================================================
   Portalen — admin
   Ret forsiden og de to ekstra sider, vælg filer til forsiden, slet filer, genopbyg søgesiden,
   ret portalens navn, styr redaktører og se hvem der har gjort hvad.
   Kun for superadmins.
   Slettede filer lægges i data/papirkurv/, så de kan hentes tilbage med FTP.
   ========================================================================= */

require __DIR__ . '/faelles.php';
$bruger = kraev_login(true);

$besked = '';
$fejl = '';
$engangskode = '';      // vises kun én gang, lige efter den er lavet
$engangsTil = '';

function papirkurv_indhold(): array
{
    $ud = ['antal' => 0, 'bytes' => 0];
    foreach (scandir(PAPIRKURV) ?: [] as $f) {
        if ($f[0] === '.' || !is_file(PAPIRKURV . '/' . $f)) continue;
        $ud['antal']++;
        $ud['bytes'] += (int)filesize(PAPIRKURV . '/' . $f);
    }
    return $ud;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $fejl = 'Siden var udløbet. Prøv igen.';
    } else {
        $handling = (string)($_POST['handling'] ?? '');

        if ($handling === 'slet') {
            $navn = rens_filnavn((string)($_POST['fil'] ?? ''));
            if ($navn === null || er_reserveret($navn) || !is_file(FIL_MAPPE . '/' . $navn)) {
                $fejl = 'Filen findes ikke. Måske er den allerede slettet.';
            } else {
                $titel = hent_indeks()['poster'][$navn]['title'] ?? $navn;
                $ok = med_laas(function () use ($navn) {
                    $til = PAPIRKURV . '/' . date('Y-m-d_His') . '_' . $navn;
                    if (!rename(FIL_MAPPE . '/' . $navn, $til)) return false;
                    indeks_fjern($navn);
                    return true;
                });
                if ($ok) {
                    $fs = forside_indstillinger();
                    if (in_array($navn, $fs['udvalgte'], true)) {
                        med_laas(fn() => gem_forside(['udvalgte' => array_values(array_diff($fs['udvalgte'], [$navn]))]));
                    }
                    log_haendelse($bruger, 'slettede: ' . $navn);
                    $besked = '"' . $titel . '" er slettet og fjernet fra søgesiden.';
                } else {
                    $fejl = 'Filen kunne ikke slettes. Tjek rettighederne på mappen filer/.';
                }
            }
        }

        elseif ($handling === 'genopbyg') {
            @set_time_limit(300);
            $idx = med_laas(fn() => indeks_genopbyg());
            log_haendelse($bruger, 'genopbyggede søgesiden');
            $medBillede = count(array_filter($idx['poster'], fn($p) => !empty($p['thumb'])));
            $besked = 'Søgesiden er bygget forfra. ' . count($idx['poster']) . ' filer er med'
                    . ($idx['sprunget'] ? ', ' . count($idx['sprunget']) . ' er sprunget over.' : '.')
                    . ' ' . $medBillede . ' af dem har et lille billede.';
        }

        elseif ($handling === 'forside') {
            $o  = trim(mb_substr((string)($_POST['overskrift'] ?? ''), 0, 150));
            $t  = mb_substr(str_replace("\r\n", "\n", (string)($_POST['tekst'] ?? '')), 0, 20000);
            $ua = trim((string)($_POST['sbtv_url'] ?? ''));
            $ut = trim(mb_substr((string)($_POST['sbtv_tekst'] ?? ''), 0, 150));
            if ($ua !== '' && sikker_adresse($ua) === '') {
                $fejl = 'Adressen til søgeportalen skal begynde med https:// (eller være en adresse på samme websted).';
            } else {
                med_laas(fn() => gem_forside(['overskrift' => $o, 'tekst' => $t,
                                              'sbtv_url' => sikker_adresse($ua), 'sbtv_tekst' => $ut]));
                log_haendelse($bruger, 'rettede forsiden');
                $besked = 'Forsiden er gemt.';
            }
        }

        elseif ($handling === 'side') {
            $nr = (int)($_POST['nr'] ?? 0);
            if (!in_array($nr, EKSTRA_SIDER, true)) {
                $fejl = 'Siden findes ikke.';
            } else {
                $ny = [
                    'fane'       => trim(mb_substr((string)($_POST['fane'] ?? ''), 0, 40)),
                    'overskrift' => trim(mb_substr((string)($_POST['overskrift'] ?? ''), 0, 150)),
                    'tekst'      => mb_substr(str_replace("\r\n", "\n", (string)($_POST['tekst'] ?? '')), 0, 20000),
                ];
                med_laas(function () use ($nr, $ny) {
                    $sider = forside_indstillinger()['sider'];
                    $sider[$nr] = $ny;
                    gem_forside(['sider' => $sider]);
                });
                log_haendelse($bruger, 'rettede side ' . $nr . ($ny['fane'] !== '' ? ': ' . $ny['fane'] : ''));
                $besked = 'Side ' . $nr . ' er gemt. ' . (side_er_klar($ny)
                    ? 'Fanen "' . $ny['fane'] . '" vises øverst på portalen.'
                    : 'Fanen vises ikke for besøgende, før siden har både et navn og en tekst.');
            }
        }

        elseif ($handling === 'udvalgt') {
            $navn = rens_filnavn((string)($_POST['fil'] ?? ''));
            if ($navn === null || !isset(hent_indeks()['poster'][$navn])) {
                $fejl = 'Filen findes ikke på søgesiden.';
            } else {
                $titel = hent_indeks()['poster'][$navn]['title'] ?? $navn;
                $med = med_laas(function () use ($navn) {
                    $u = forside_indstillinger()['udvalgte'];
                    if (in_array($navn, $u, true)) { $u = array_values(array_diff($u, [$navn])); $med = false; }
                    else { $u[] = $navn; $med = true; }
                    gem_forside(['udvalgte' => $u]);
                    return $med;
                });
                log_haendelse($bruger, ($med ? 'valgte til forsiden: ' : 'fjernede fra forsiden: ') . $navn);
                $besked = '"' . $titel . '" ' . ($med ? 'vises nu på forsiden.' : 'er fjernet fra forsiden.');
            }
        }

        elseif ($handling === 'titel') {
            $t = trim(mb_substr((string)($_POST['titel'] ?? ''), 0, 150));
            $u = trim(mb_substr((string)($_POST['undertitel'] ?? ''), 0, 200));
            med_laas(function () use ($t, $u) {
                skriv_json(INDSTILLINGER, ['titel' => $t !== '' ? $t : 'Lokalhistorie på tværs af generationer', 'undertitel' => $u]);
                skriv_statisk_soegeside(hent_indeks());
            });
            log_haendelse($bruger, 'ændrede portalens navn');
            $besked = 'Portalens navn er gemt.';
        }

        elseif ($handling === 'ny_bruger') {
            $navn = mb_strtolower(trim((string)($_POST['navn'] ?? '')), 'UTF-8');
            if (!gyldigt_brugernavn($navn)) {
                $fejl = 'Brugernavnet skal være 2–30 tegn: små bogstaver, tal, punktum, bindestreg eller understreg.';
            } elseif (isset(config_brugere()[$navn]) || isset(redaktoerer()[$navn])) {
                $fejl = 'Der findes allerede en bruger med navnet "' . $navn . '".';
            } else {
                $kode = lav_engangskode();
                $ok = med_laas(function () use ($navn, $kode, $bruger) {
                    $r = redaktoerer();
                    if (isset($r[$navn])) return false;
                    $r[$navn] = ['hash' => lav_hash($kode), 'aktiv' => true, 'skal_skifte' => true,
                                 'oprettet' => time(), 'oprettet_af' => $bruger];
                    ksort($r);
                    return skriv_json(BRUGER_FIL, $r);
                });
                if ($ok) {
                    log_haendelse($bruger, 'oprettede redaktøren ' . $navn);
                    $engangskode = $kode; $engangsTil = $navn;
                } else {
                    $fejl = 'Brugeren kunne ikke oprettes. Tjek rettighederne på mappen data/.';
                }
            }
        }

        elseif (in_array($handling, ['ny_kode', 'luk', 'genaabn'], true)) {
            $navn = (string)($_POST['navn'] ?? '');
            if (!er_redaktoer_fra_admin($navn)) {
                $fejl = 'Brugeren findes ikke, eller den står i config.php og kan kun rettes der.';
            } else {
                $kode = $handling === 'ny_kode' ? lav_engangskode() : '';
                $ok = med_laas(function () use ($navn, $handling, $kode) {
                    $r = redaktoerer();
                    if (!isset($r[$navn])) return false;
                    if ($handling === 'ny_kode'){ $r[$navn]['hash'] = lav_hash($kode); $r[$navn]['skal_skifte'] = true; }
                    if ($handling === 'luk'){ $r[$navn]['aktiv'] = false; $r[$navn]['lukket'] = time(); }
                    if ($handling === 'genaabn'){ $r[$navn]['aktiv'] = true; unset($r[$navn]['lukket']); }
                    return skriv_json(BRUGER_FIL, $r);
                });
                if (!$ok) {
                    $fejl = 'Ændringen kunne ikke gemmes. Tjek rettighederne på mappen data/.';
                } elseif ($handling === 'ny_kode') {
                    log_haendelse($bruger, 'lavede ny engangskode til ' . $navn);
                    $engangskode = $kode; $engangsTil = $navn;
                } elseif ($handling === 'luk') {
                    log_haendelse($bruger, 'lukkede redaktøren ' . $navn);
                    $besked = $navn . ' er lukket og kan ikke logge ind længere.';
                } else {
                    log_haendelse($bruger, 'genåbnede redaktøren ' . $navn);
                    $besked = $navn . ' er åbnet igen og kan logge ind med sin gamle adgangskode.';
                }
            }
        }

        elseif ($handling === 'toem') {
            $n = 0;
            foreach (scandir(PAPIRKURV) ?: [] as $f) {
                if ($f[0] !== '.' && is_file(PAPIRKURV . '/' . $f) && @unlink(PAPIRKURV . '/' . $f)) $n++;
            }
            log_haendelse($bruger, 'tømte papirkurven (' . $n . ' filer)');
            $besked = 'Papirkurven er tømt.';
        }
    }
}

$indeks = hent_indeks();
$log = laes_json(UPLOAD_LOG, []);
$ind = indstillinger();
$fs = forside_indstillinger();
$kurv = papirkurv_indhold();

/* Tjek om der ligger filer i mappen, som indekset ikke kender (fx lagt op med FTP). */
$ukendte = 0;
foreach (scandir(FIL_MAPPE) ?: [] as $f) {
    if ($f[0] === '.' || !preg_match('/\.html?$/i', $f) || er_reserveret($f)) continue;
    if (!isset($indeks['poster'][$f]) && !isset($indeks['sprunget'][$f])) $ukendte++;
}
$forsvundne = 0;
foreach (array_keys($indeks['poster']) as $f) {
    if (!is_file(FIL_MAPPE . '/' . $f)) $forsvundne++;
}

$poster = $indeks['poster'];
uasort($poster, fn($a, $b) => strcoll(mb_strtolower($a['title']), mb_strtolower($b['title'])));

side_top('Admin', 'Ret forsiden og de to ekstra sider, vælg filer til forsiden og ryd op.', $bruger, 'admin');
?>

<?php if ($besked !== ''): ?>
<div class="besked" role="status"><p><?= h($besked) ?></p></div>
<?php endif; ?>
<?php if ($fejl !== ''): ?>
<div class="besked fejl-b" role="alert"><p><?= h($fejl) ?></p></div>
<?php endif; ?>
<?php if ($engangskode !== ''): ?>
<div class="besked" role="status" id="engangskode" tabindex="-1">
  <p>Engangskode til <strong><?= h($engangsTil) ?></strong>:</p>
  <p style="font-size:1.5rem;font-family:ui-monospace,Menlo,Consolas,monospace;letter-spacing:.05em;margin:.4rem 0"><?= h($engangskode) ?></p>
  <p>Giv koden til <?= h($engangsTil) ?> personligt eller i en sms. Den vises kun nu.
    Første gang <?= h($engangsTil) ?> logger ind, skal vedkommende vælge sin egen adgangskode.</p>
<?php $loginAdr = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://'
        . ($_SERVER['HTTP_HOST'] ?? '') . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/login.php'; ?>
  <label class="felt" for="smsTekst">Tekst, du kan kopiere og sende</label>
  <textarea class="felt" id="smsTekst" rows="3" readonly style="width:100%;font-family:inherit;font-size:1rem"
>Log ind på <?= h($loginAdr) ?> med brugernavnet <?= h($engangsTil) ?> og engangskoden <?= h($engangskode) ?> – du bliver bedt om at vælge din egen adgangskode.</textarea>
</div>
<script>document.getElementById("engangskode").focus();</script>
<?php endif; ?>

<nav class="hop" aria-label="Gå til et afsnit">
  <span>Gå til:</span>
  <a href="#h-forside">Forsiden</a>
<?php foreach ($fs['sider'] as $nr => $side): ?>
  <a href="#h-side<?= $nr ?>">Side <?= $nr ?><?= $side['fane'] !== '' ? ' (' . h($side['fane']) . ')' : '' ?></a>
<?php endforeach; ?>
  <a href="#h-filer">Filer</a>
  <a href="#h-brugere">Brugere</a>
  <a href="#h-titel">Portalens navn</a>
  <a href="#h-vedl">Vedligeholdelse</a>
  <a href="#h-log">Hvem har gjort hvad</a>
</nav>

<?php if ($ukendte || $forsvundne): ?>
<div class="besked fejl-b">
  <p><?php
    $dele = [];
    if ($ukendte) $dele[] = $ukendte . ($ukendte === 1 ? ' fil ligger' : ' filer ligger') . ' i mappen uden at være med på søgesiden';
    if ($forsvundne) $dele[] = $forsvundne . ($forsvundne === 1 ? ' post peger' : ' poster peger') . ' på filer, der ikke findes mere';
    echo h(implode(', og ', $dele)) . '.';
  ?> Tryk på <strong>Byg søgesiden forfra</strong> nederst for at rette det.</p>
</div>
<?php endif; ?>

<section class="panel" aria-labelledby="h-forside">
  <h2 id="h-forside">Forsiden</h2>
  <form method="post" action="admin.php">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="forside">
    <label class="felt" for="overskrift">Stor overskrift øverst på forsiden</label>
    <input class="felt" id="overskrift" name="overskrift" type="text" maxlength="150"
           placeholder="Står den tom, bruges portalens navn" value="<?= h($fs['overskrift']) ?>">
    <label class="felt" for="tekst">Tekst om projektet</label>
    <textarea class="felt" id="tekst" name="tekst" rows="14" aria-describedby="tekstHjaelp"><?= h($fs['tekst']) ?></textarea>
    <div class="hint" id="tekstHjaelp">
      <p style="margin:.2rem 0">Skriv almindelig tekst. Lidt formatering er mulig:</p>
      <ul style="margin:.2rem 0 0;padding-left:1.3rem">
        <li>En tom linje laver et nyt afsnit.</li>
        <li><code>## Overskrift</code> på sin egen linje laver en mellemoverskrift.</li>
        <li>Linjer, der begynder med <code>- </code>, bliver en punktopstilling.</li>
        <li><code>**sådan**</code> giver <strong>fed skrift</strong>.</li>
        <li><code>[Læs mere](https://…)</code> laver et link.</li>
      </ul>
    </div>
    <label class="felt" for="sbtv_url">Link til den fælles søgeportal (kan stå tom)</label>
    <input class="felt" id="sbtv_url" name="sbtv_url" type="text" maxlength="500" inputmode="url"
           spellcheck="false" placeholder="https://sfbbilleder.eu/over/sbtv/forside.php" value="<?= h($fs['sbtv_url']) ?>">
    <label class="felt" for="sbtv_tekst">Tekst på knappen</label>
    <input class="felt" id="sbtv_tekst" name="sbtv_tekst" type="text" maxlength="150"
           placeholder="Gå til den fælles søgeportal" value="<?= h($fs['sbtv_tekst']) ?>">
    <p style="margin:1rem 0 0;display:flex;gap:.8rem;flex-wrap:wrap;align-items:center">
      <button class="stor" type="submit">Gem forsiden</button>
      <a href="index.php" target="_blank" rel="noopener">Se forsiden</a>
    </p>
  </form>
  <p class="hint" style="margin-top:1.2rem"><strong>Filer på forsiden:</strong>
  <?= $fs['udvalgte'] ? count($fs['udvalgte']) . ' valgt. De vises i den rækkefølge, de er valgt.'
      : 'Ingen valgt endnu, så forsiden viser de nyeste filer.' ?>
  Vælg dem med knappen <strong>På forsiden</strong> ved hver fil i listen herunder.</p>
</section>

<?php foreach ($fs['sider'] as $nr => $side): $klar = side_er_klar($side); ?>
<section class="panel" aria-labelledby="h-side<?= $nr ?>">
  <h2 id="h-side<?= $nr ?>">Side <?= $nr ?><?= $side['fane'] !== '' ? ': ' . h($side['fane']) : '' ?></h2>
  <p><?= $klar ? '<span class="ok">Fanen vises øverst på portalen.</span> Vil du skjule den igen, så slet fanens navn og gem. Teksten bliver liggende.'
      : 'Fanen vises ikke for besøgende endnu. Den kommer frem, når siden har både et navn og en tekst.' ?></p>
  <form method="post" action="admin.php">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="side">
    <input type="hidden" name="nr" value="<?= $nr ?>">
    <label class="felt" for="fane<?= $nr ?>">Fanens navn (kort, fx «Om projektet»)</label>
    <input class="felt" id="fane<?= $nr ?>" name="fane" type="text" maxlength="40" value="<?= h($side['fane']) ?>">
    <label class="felt" for="overskrift<?= $nr ?>">Stor overskrift øverst på siden</label>
    <input class="felt" id="overskrift<?= $nr ?>" name="overskrift" type="text" maxlength="150"
           placeholder="Står den tom, bruges fanens navn" value="<?= h($side['overskrift']) ?>">
    <label class="felt" for="tekst<?= $nr ?>">Tekst</label>
    <textarea class="felt" id="tekst<?= $nr ?>" name="tekst" rows="14" aria-describedby="tekstHjaelp<?= $nr ?>"><?= h($side['tekst']) ?></textarea>
    <p class="hint" id="tekstHjaelp<?= $nr ?>">Formateringen er den samme som på forsiden.
      Vil du linke til siden fra en af de andre, så skriv <code>[Læs mere](index.php?side=<?= $nr ?>)</code>.</p>
    <p style="margin:1rem 0 0;display:flex;gap:.8rem;flex-wrap:wrap;align-items:center">
      <button class="stor" type="submit">Gem side <?= $nr ?></button>
      <a href="index.php?side=<?= $nr ?>" target="_blank" rel="noopener">Se side <?= $nr ?></a>
    </p>
  </form>
</section>
<?php endforeach; ?>

<section class="panel" aria-labelledby="h-filer">
  <h2 id="h-filer">Filer på søgesiden (<?= count($poster) ?>)</h2>
<?php if (!$poster): ?>
  <p class="tomt">Der er ingen filer endnu. <a href="upload.php">Læg filer op</a></p>
<?php else: ?>
  <div class="raekke" style="margin-bottom:.8rem">
    <div>
      <label class="felt" for="adminSoeg">Find en fil</label>
      <input class="felt" id="adminSoeg" type="search" placeholder="Titel, filnavn, udgiver eller hvem der lagde den op">
    </div>
    <div style="flex:0 1 16rem">
      <label class="felt" for="adminSort">Rækkefølge</label>
      <select class="felt" id="adminSort">
        <option value="titel">Titel A–Å</option>
        <option value="nyeste">Senest lagt op først</option>
        <option value="stoerst">Største filer først</option>
      </select>
    </div>
  </div>
  <p class="hint" id="adminAntal" role="status" aria-live="polite"></p>
  <details class="filvis" id="filVis">
  <summary>Vis alle <?= count($poster) ?> filer</summary>
  <ul class="liste" id="adminListe">
<?php foreach ($poster as $navn => $p):
        $l = $log[$navn] ?? null;
        $af = $l ? ('Lagt op af ' . $l['af'] . ', ' . dansk_tid((int)$l['tid'])) : 'Lagt op udenom, fx med FTP';
        $meta = array_filter([$navn, $p['type'] ?: null, $p['publisher'] ?: null, menneske_str((int)($p['storrelse'] ?? 0))]);
        $paaForside = in_array($navn, $fs['udvalgte'], true);
        $soeg = mb_strtolower($p['title'] . ' ' . $navn . ' ' . $p['publisher'] . ' ' . ($l['af'] ?? '') . ($paaForside ? ' forsiden' : ''), 'UTF-8'); ?>
    <li data-soeg="<?= h($soeg) ?>" data-titel="<?= h(mb_strtolower($p['title'], 'UTF-8')) ?>"
        data-tid="<?= (int)($l['tid'] ?? 0) ?>" data-str="<?= (int)($p['storrelse'] ?? 0) ?>">
      <span class="hoved">
        <a class="t" href="filer/<?= h(rawurlencode($navn)) ?>" target="_blank" rel="noopener"><?= h($p['title']) ?></a><?= $p['link'] !== '' ? ' <span class="m" style="display:inline">↗ henviser videre</span>' : '' ?>
        <span class="m"><?= h(implode(' · ', $meta)) ?></span>
        <span class="m"><?= h($af) ?></span>
        <?php if ($paaForside): ?><span class="m"><strong>&#9733; Vises på forsiden</strong></span><?php endif; ?>
      </span>
      <form method="post" action="admin.php">
        <?= csrf_felt() ?>
        <input type="hidden" name="handling" value="udvalgt">
        <input type="hidden" name="fil" value="<?= h($navn) ?>">
        <button class="rolig" type="submit" aria-pressed="<?= $paaForside ? 'true' : 'false' ?>"
                aria-label="Vis <?= h($p['title']) ?> på forsiden"><?= $paaForside ? '&#9733; På forsiden' : 'På forsiden' ?></button>
      </form>
      <form method="post" action="admin.php" data-titel="<?= h($p['title']) ?>" class="sletform">
        <?= csrf_felt() ?>
        <input type="hidden" name="handling" value="slet">
        <input type="hidden" name="fil" value="<?= h($navn) ?>">
        <button class="slet" type="submit" aria-label="Slet <?= h($p['title']) ?>">Slet</button>
      </form>
    </li>
<?php endforeach; ?>
  </ul>
  </details>
<?php endif; ?>
</section>

<?php if ($indeks['sprunget']): ?>
<section class="panel" aria-labelledby="h-sprunget">
  <h2 id="h-sprunget">Filer der ikke er med på søgesiden (<?= count($indeks['sprunget']) ?>)</h2>
  <p>De ligger i mappen, men mangler metadata. De er sandsynligvis lagt op med FTP.</p>
  <ul class="liste">
<?php foreach ($indeks['sprunget'] as $navn => $grund): ?>
    <li>
      <span class="hoved">
        <a class="t" href="filer/<?= h(rawurlencode($navn)) ?>" target="_blank" rel="noopener"><?= h($navn) ?></a>
        <span class="m"><?= h(ucfirst((string)$grund)) ?></span>
      </span>
      <form method="post" action="admin.php" data-titel="<?= h($navn) ?>" class="sletform">
        <?= csrf_felt() ?>
        <input type="hidden" name="handling" value="slet">
        <input type="hidden" name="fil" value="<?= h($navn) ?>">
        <button class="slet" type="submit" aria-label="Slet <?= h($navn) ?>">Slet</button>
      </form>
    </li>
<?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<section class="panel" aria-labelledby="h-brugere">
  <h2 id="h-brugere">Brugere</h2>
  <p class="hint"><strong>Superadmins</strong> kan alt og står i config.php. <strong>Redaktører</strong>
  kan lægge filer op og skifte deres egen adgangskode, men ikke slette filer eller styre brugere.</p>
  <ul class="liste">
<?php foreach (array_keys(config_brugere()) as $navn): ?>
    <li>
      <span class="hoved"><span class="t"><?= h($navn) ?></span>
        <span class="m"><?= er_admin($navn) ? 'Superadmin' : 'Redaktør' ?> · står i config.php</span></span>
    </li>
<?php endforeach; ?>
<?php foreach (redaktoerer() as $navn => $r):
        if (isset(config_brugere()[$navn])) continue;
        $status = empty($r['aktiv']) ? 'Lukket' . (!empty($r['lukket']) ? ' ' . dansk_tid((int)$r['lukket'], false) : '')
                : (!empty($r['skal_skifte']) ? 'Har endnu ikke valgt sin egen adgangskode' : 'Aktiv'); ?>
    <li>
      <span class="hoved"><span class="t"><?= h($navn) ?></span>
        <span class="m">Redaktør · <?= h($status) ?> · oprettet <?= h(dansk_tid((int)($r['oprettet'] ?? 0), false)) ?><?= !empty($r['oprettet_af']) ? ' af ' . h($r['oprettet_af']) : '' ?></span></span>
      <span style="display:flex;gap:.5rem;flex-wrap:wrap">
<?php if (!empty($r['aktiv'])): ?>
        <form method="post" action="admin.php"><?= csrf_felt() ?><input type="hidden" name="handling" value="ny_kode"><input type="hidden" name="navn" value="<?= h($navn) ?>">
          <button class="rolig" type="submit" aria-label="Lav ny engangskode til <?= h($navn) ?>">Ny engangskode</button></form>
        <form method="post" action="admin.php" class="lukform" data-navn="<?= h($navn) ?>"><?= csrf_felt() ?><input type="hidden" name="handling" value="luk"><input type="hidden" name="navn" value="<?= h($navn) ?>">
          <button class="slet" type="submit" aria-label="Luk <?= h($navn) ?>">Luk</button></form>
<?php else: ?>
        <form method="post" action="admin.php"><?= csrf_felt() ?><input type="hidden" name="handling" value="genaabn"><input type="hidden" name="navn" value="<?= h($navn) ?>">
          <button class="rolig" type="submit" aria-label="Genåbn <?= h($navn) ?>">Genåbn</button></form>
<?php endif; ?>
      </span>
    </li>
<?php endforeach; ?>
  </ul>

  <form method="post" action="admin.php" style="margin-top:1.2rem">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="ny_bruger">
    <div class="raekke">
      <div>
        <label class="felt" for="nyNavn">Opret ny redaktør – brugernavn</label>
        <input class="felt" id="nyNavn" name="navn" type="text" maxlength="30" autocapitalize="none"
               spellcheck="false" placeholder="fx bente" required pattern="[a-zæøå0-9][a-zæøå0-9._\-]{1,29}">
      </div>
      <div style="flex:0 0 auto"><button class="stor" type="submit">Opret redaktør</button></div>
    </div>
    <p class="hint">Der laves en engangskode, som du giver videre. Små bogstaver, tal, punktum og bindestreg.</p>
  </form>
</section>

<section class="panel" aria-labelledby="h-titel">
  <h2 id="h-titel">Portalens navn</h2>
  <p class="hint" style="margin-top:0">Står i båndet øverst på alle sider og på søgesiden, der virker uden internet.</p>
  <form method="post" action="admin.php">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="titel">
    <label class="felt" for="titel">Navn</label>
    <input class="felt" id="titel" name="titel" type="text" maxlength="150" value="<?= h($ind['titel']) ?>">
    <label class="felt" for="undertitel">Linje under overskriften (kan stå tom)</label>
    <input class="felt" id="undertitel" name="undertitel" type="text" maxlength="200"
           placeholder="fx Et projekt fra Syd for Banen" value="<?= h($ind['undertitel']) ?>">
    <p style="margin:1rem 0 0"><button class="stor" type="submit">Gem navnet</button></p>
  </form>
</section>

<section class="panel" aria-labelledby="h-vedl">
  <h2 id="h-vedl">Vedligeholdelse</h2>
  <form method="post" action="admin.php">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="genopbyg">
    <button class="rolig" type="submit">Byg søgesiden forfra</button>
    <p class="hint">Læser alle filer i mappen igen og laver små billeder til de filer, der mangler dem.
    Brug den, hvis der er lagt filer op eller slettet filer med FTP – og én gang efter opdateringen,
    så de filer, der allerede ligger her, også får billeder.<?php
      if (!function_exists('imagecreatefromstring')) echo ' <strong>Webhotellet har ikke GD, så der kan ikke laves billeder.</strong>';
    ?></p>
  </form>

  <form method="post" action="admin.php" style="margin-top:1.3rem" id="toemForm">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="toem">
    <button class="rolig" type="submit" <?= $kurv['antal'] ? '' : 'disabled' ?>>Tøm papirkurven</button>
    <p class="hint"><?= $kurv['antal']
        ? 'Der ligger ' . $kurv['antal'] . ($kurv['antal'] === 1 ? ' slettet fil' : ' slettede filer')
          . ' (' . h(menneske_str($kurv['bytes'])) . ') i data/papirkurv/. De kan hentes tilbage med FTP, indtil papirkurven tømmes.'
        : 'Papirkurven er tom.' ?></p>
  </form>

  <p class="hint" style="margin-top:1.3rem">Mappen <strong>filer/</strong> indeholder altid en færdig
  <strong>soegeside.html</strong>. Kopierer du hele mappen – også undermappen <strong>thumbs/</strong> med de små
  billeder – til et USB-stik, har du et arkiv, der virker uden internet.</p>
</section>

<section class="panel" aria-labelledby="h-log">
  <h2 id="h-log">Hvem har gjort hvad</h2>
<?php $haend = seneste_haendelser(40); if (!$haend): ?>
  <p class="tomt">Der er ikke sket noget endnu.</p>
<?php else: ?>
  <div class="logramme">
  <table class="log">
    <thead><tr><th scope="col">Tidspunkt</th><th scope="col">Bruger</th><th scope="col">Hændelse</th></tr></thead>
    <tbody>
<?php foreach ($haend as $e): ?>
      <tr><td style="white-space:nowrap"><?= h($e['tid']) ?></td><td><?= h($e['bruger']) ?></td><td><?= h($e['tekst']) ?></td></tr>
<?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
</section>

<script>
document.querySelectorAll(".sletform").forEach(f => f.addEventListener("submit", e => {
  if (!confirm("Slet \"" + f.dataset.titel + "\"?\n\nFilen fjernes fra søgesiden og lægges i papirkurven.")) e.preventDefault();
}));
document.querySelectorAll(".lukform").forEach(f => f.addEventListener("submit", e => {
  if (!confirm("Luk " + f.dataset.navn + "?\n\nBrugeren kan ikke logge ind, før du åbner den igen.")) e.preventDefault();
}));
const toem = document.getElementById("toemForm");
if (toem) toem.addEventListener("submit", e => {
  if (!confirm("Tøm papirkurven?\n\nDe slettede filer forsvinder for altid.")) e.preventDefault();
});

(function(){
  const liste = document.getElementById("adminListe");
  if (!liste) return;
  const soeg = document.getElementById("adminSoeg");
  const sort = document.getElementById("adminSort");
  const antal = document.getElementById("adminAntal");
  const fold = document.getElementById("filVis");
  const alle = Array.from(liste.children);

  /* Alle ord skal findes, men ikke nødvendigvis ved siden af hinanden. */
  function vis(){
    const q = soeg.value.trim().toLowerCase();
    const ord = q.split(/\s+/).filter(Boolean);
    const s = sort.value;
    const raekker = alle.slice().sort((a, b) => {
      if (s === "nyeste") return b.dataset.tid - a.dataset.tid;
      if (s === "stoerst") return b.dataset.str - a.dataset.str;
      return a.dataset.titel.localeCompare(b.dataset.titel, "da");
    });
    let n = 0;
    raekker.forEach(li => {
      const med = ord.every(w => li.dataset.soeg.indexOf(w) !== -1);
      li.hidden = !med;
      if (med) n++;
      liste.appendChild(li);
    });
    antal.textContent = q ? (n ? "Viser " + n + " af " + alle.length + " filer." : "Ingen filer passer til søgningen.") : "";
    if (q) fold.open = true;
  }
  soeg.addEventListener("input", vis);
  sort.addEventListener("change", vis);
  vis();
})();
</script>
<?php side_bund();
