<?php
/* =========================================================================
   Skovapps · Søgeportal — projektsider
   Læg HTML-sider op i mappen projekter/ i roden af webhotellet, hvor det lille
   CMS (skovapps.dk) henter dem. Siderne kommer IKKE på søgesiden og bliver ikke
   indekseret. En side med samme navn som en eksisterende erstatter den gamle.
   Slettede sider lægges i data/papirkurv/. Kun for superadmins, fordi siderne
   lægges uden for søgeportalens egen mappe.
   Her kan også hjemmesidens site.json lægges op. Den kontrolleres (skal være gyldig
   JSON), og den gamle gemmes først som sikkerhedskopi, så den kan hentes tilbage.
   ========================================================================= */

require __DIR__ . '/faelles.php';

$erAjax = isset($_GET['ajax']);

function svar_json(array $d): void
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($d, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($erAjax) {
    $b = aktuel_bruger();
    if ($b === null) svar_json(['ok' => false, 'fejl' => 'Du er ikke logget ind mere. Genindlæs siden og log ind igen.']);
    if (skal_skifte_kode($b)) svar_json(['ok' => false, 'fejl' => 'Vælg først din egen adgangskode under «Skift adgangskode».']);
    if (!er_admin($b)) svar_json(['ok' => false, 'fejl' => 'Kun admin kan lægge projektsider op.']);
}
$bruger = kraev_login(true);

$mappeOk = is_dir(PROJEKT_MAPPE) && is_writable(PROJEKT_MAPPE);

/* Finder en eksisterende side med samme navn, også hvis store og små bogstaver er forskellige. */
function find_projekt(string $navn): ?string
{
    if (is_file(PROJEKT_MAPPE . '/' . $navn)) return $navn;
    $lille = mb_strtolower($navn, 'UTF-8');
    foreach (scandir(PROJEKT_MAPPE) ?: [] as $f) {
        if (mb_strtolower($f, 'UTF-8') === $lille && is_file(PROJEKT_MAPPE . '/' . $f)) return $f;
    }
    return null;
}

/* Titlen fra <title> i starten af filen, kun til visning på denne side. */
function projekt_titel(string $sti, string $navn): string
{
    $fh = @fopen($sti, 'rb');
    if (!$fh) return $navn;
    $s = (string)fread($fh, 256 * 1024);
    fclose($fh);
    if (preg_match('~<title[^>]*>(.*?)</title>~is', $s, $m)) {
        $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        if ($t !== '') return mb_substr($t, 0, 150);
    }
    return $navn;
}

/* ---- site.json ---- */
function site_kopier(): array
{
    $ud = [];
    foreach (is_dir(SITE_BACKUP) ? (scandir(SITE_BACKUP) ?: []) : [] as $f) {
        if (preg_match('/^\d{4}-\d{2}-\d{2}_\d{6}_site\.json$/', $f)) $ud[] = $f;
    }
    rsort($ud);   // nyeste først (navnet begynder med dato og tid)
    return $ud;
}

/* Gemmer den nuværende site.json som sikkerhedskopi og rydder op, så kun de nyeste bliver. */
function site_tag_kopi(): bool
{
    if (!is_file(SITE_JSON)) return true;
    if (!is_dir(SITE_BACKUP) && !@mkdir(SITE_BACKUP, 0755, true)) return false;
    $navn = date('Y-m-d_His') . '_site.json';
    if (!copy(SITE_JSON, SITE_BACKUP . '/' . $navn)) return false;
    foreach (array_slice(site_kopier(), SITE_KOPIER) as $gammel) @unlink(SITE_BACKUP . '/' . $gammel);
    return true;
}

/* Kontrollerer indholdet og skriver det som site.json. Returnerer en fejltekst eller ''. */
function site_skriv(string $indhold): string
{
    if (strlen($indhold) > 2 * 1024 * 1024) return 'filen er for stor til at være en site.json';
    $indhold = preg_replace('/^\xEF\xBB\xBF/', '', $indhold);   // BOM fra nogle teksteditorer
    $data = json_decode($indhold, true);
    if (!is_array($data) || ($data && array_keys($data) === range(0, count($data) - 1))) {
        return json_last_error() !== JSON_ERROR_NONE
            ? 'filen er ikke gyldig JSON, så den er ikke lagt op (' . json_last_error_msg() . '). Den gamle site.json er urørt'
            : 'filen er gyldig JSON, men ligner ikke en site.json. Den gamle er urørt';
    }
    $mappe = dirname(SITE_JSON);
    if (!is_dir($mappe) || !is_writable($mappe)) return 'serveren må ikke skrive i ' . $mappe;
    if (!site_tag_kopi()) return 'den gamle site.json kunne ikke gemmes som sikkerhedskopi, så intet er ændret';
    $tmp = $mappe . '/.site-' . bin2hex(random_bytes(6));
    if (file_put_contents($tmp, $indhold) === false) return 'filen kunne ikke gemmes på serveren';
    @chmod($tmp, 0644);
    if (!rename($tmp, SITE_JSON)) { @unlink($tmp); return 'filen kunne ikke gemmes på serveren'; }
    return '';
}

/* ---- Én fil ---- */
function haandter_projekt(string $origNavn, string $tmp, int $fejlkode, string $bruger): array
{
    $vist = $origNavn !== '' ? $origNavn : '(uden navn)';

    if ($fejlkode === UPLOAD_ERR_INI_SIZE || $fejlkode === UPLOAD_ERR_FORM_SIZE) {
        return ['ok' => false, 'navn' => $vist,
                'fejl' => 'filen er større end serveren tillader (' . menneske_str(maks_upload()) . ')'];
    }
    if ($fejlkode === UPLOAD_ERR_NO_FILE) return ['ok' => false, 'navn' => $vist, 'fejl' => 'ingen fil valgt'];
    if ($fejlkode !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
        return ['ok' => false, 'navn' => $vist, 'fejl' => 'filen kom ikke helt frem. Prøv igen'];
    }

    $navn = rens_filnavn($origNavn);
    if ($navn === null) {
        return ['ok' => false, 'navn' => $vist,
                'fejl' => 'filnavnet kan ikke bruges. Det skal ende på .html og må ikke indeholde # % ? eller /'];
    }
    if (er_reserveret($navn)) {
        return ['ok' => false, 'navn' => $navn, 'fejl' => 'dette navn er reserveret. Giv filen et andet navn'];
    }
    if (!is_dir(PROJEKT_MAPPE) || !is_writable(PROJEKT_MAPPE)) {
        return ['ok' => false, 'navn' => $navn, 'fejl' => 'mappen projekter/ findes ikke eller må ikke skrives i'];
    }
    $start = (string)file_get_contents($tmp, false, null, 0, 4096);
    if (!preg_match('/<(!doctype\s+html|html|head|body|meta|title)\b/i', $start)) {
        return ['ok' => false, 'navn' => $navn, 'fejl' => 'filen ligner ikke en HTML-side'];
    }

    return med_laas(function () use ($navn, $tmp, $bruger) {
        $gammel = find_projekt($navn);
        $mal = PROJEKT_MAPPE . '/' . $navn;
        $mellem = PROJEKT_MAPPE . '/.upload-' . bin2hex(random_bytes(6));

        if (!move_uploaded_file($tmp, $mellem)) {
            return ['ok' => false, 'navn' => $navn, 'fejl' => 'filen kunne ikke gemmes på serveren'];
        }
        @chmod($mellem, 0644);
        /* Hed den gamle side det samme med andre store/små bogstaver, fjernes den. */
        if ($gammel !== null && $gammel !== $navn) @unlink(PROJEKT_MAPPE . '/' . $gammel);
        if (!rename($mellem, $mal)) {
            @unlink($mellem);
            return ['ok' => false, 'navn' => $navn, 'fejl' => 'filen kunne ikke gemmes på serveren'];
        }

        $log = laes_json(PROJEKT_LOG, []);
        if ($gammel !== null && $gammel !== $navn) unset($log[$gammel]);
        $log[$navn] = ['af' => $bruger, 'tid' => time()];
        skriv_json(PROJEKT_LOG, $log);

        log_haendelse($bruger, ($gammel !== null ? 'skiftede projektside ud: ' : 'lagde projektside op: ') . $navn);
        return ['ok' => true, 'navn' => $navn, 'titel' => projekt_titel($mal, $navn),
                'status' => $gammel !== null ? 'skiftet ud' : 'ny'];
    });
}

/* ---- Modtag ---- */
$resultater = [];
$generelFejl = '';
$besked = '';
$siteBesked = '';
$siteFejl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $laengde = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    if (empty($_POST) && empty($_FILES) && $laengde > 0) {
        $generelFejl = 'Det du sendte var større end serveren tillader ('
                     . menneske_str(maks_upload()) . '). Læg færre eller mindre filer op ad gangen.';
    } elseif (!csrf_ok()) {
        $generelFejl = 'Siden var udløbet. Genindlæs siden og prøv igen.';
    } elseif (($_POST['handling'] ?? '') === 'site') {
        $f = $_FILES['site'] ?? null;
        if (!$f || is_array($f['name']) || (int)$f['error'] === UPLOAD_ERR_NO_FILE) {
            $siteFejl = 'Vælg først en site.json.';
        } elseif ((int)$f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string)$f['tmp_name'])) {
            $siteFejl = 'Filen kom ikke helt frem. Prøv igen.';
        } elseif (!preg_match('/\.json$/i', (string)$f['name'])) {
            $siteFejl = 'Det skal være en .json-fil, fx site.json.';
        } else {
            $fejl = med_laas(fn() => site_skriv((string)file_get_contents((string)$f['tmp_name'])));
            if ($fejl !== '') {
                $siteFejl = ucfirst($fejl) . '.';
            } else {
                log_haendelse($bruger, 'lagde site.json op');
                $siteBesked = 'site.json er lagt op, og hjemmesiden bruger den nu. Den gamle er gemt som sikkerhedskopi.';
            }
        }
    } elseif (($_POST['handling'] ?? '') === 'gendan') {
        $navn = (string)($_POST['kopi'] ?? '');
        if (!in_array($navn, site_kopier(), true)) {
            $siteFejl = 'Sikkerhedskopien findes ikke længere.';
        } else {
            $fejl = med_laas(fn() => site_skriv((string)file_get_contents(SITE_BACKUP . '/' . $navn)));
            if ($fejl !== '') {
                $siteFejl = ucfirst($fejl) . '.';
            } else {
                log_haendelse($bruger, 'hentede site.json tilbage fra ' . $navn);
                $siteBesked = 'site.json er hentet tilbage fra kopien ' . $navn . '. Den, der lå der før, er også gemt som kopi.';
            }
        }
    } elseif (($_POST['handling'] ?? '') === 'slet') {
        $navn = rens_filnavn((string)($_POST['fil'] ?? ''));
        if ($navn === null || !is_file(PROJEKT_MAPPE . '/' . $navn)) {
            $generelFejl = 'Siden findes ikke. Måske er den allerede slettet.';
        } else {
            $titel = projekt_titel(PROJEKT_MAPPE . '/' . $navn, $navn);
            $ok = med_laas(function () use ($navn) {
                $til = PAPIRKURV . '/' . date('Y-m-d_His') . '_projekter_' . $navn;
                if (!rename(PROJEKT_MAPPE . '/' . $navn, $til)) return false;
                $log = laes_json(PROJEKT_LOG, []);
                unset($log[$navn]);
                skriv_json(PROJEKT_LOG, $log);
                return true;
            });
            if ($ok) {
                log_haendelse($bruger, 'slettede projektside: ' . $navn);
                $besked = '"' . $titel . '" er slettet. Den ligger i papirkurven, indtil den tømmes på admin-siden.';
            } else {
                $generelFejl = 'Siden kunne ikke slettes. Tjek rettighederne på mappen projekter/.';
            }
        }
    } else {
        @set_time_limit(300);
        $f = $_FILES['filer'] ?? null;
        if ($f && is_array($f['name'])) {
            foreach ($f['name'] as $i => $n) {
                $resultater[] = haandter_projekt((string)$n, (string)$f['tmp_name'][$i], (int)$f['error'][$i], $bruger);
            }
        } elseif ($f) {
            $resultater[] = haandter_projekt((string)$f['name'], (string)$f['tmp_name'], (int)$f['error'], $bruger);
        } else {
            $generelFejl = 'Der var ingen filer med.';
        }
    }
    if ($erAjax) {
        if ($generelFejl !== '') svar_json(['ok' => false, 'fejl' => $generelFejl]);
        svar_json($resultater[0] ?? ['ok' => false, 'fejl' => 'Der var ingen filer med.']);
    }
}

/* ---- Siderne i mappen, nyeste først ---- */
$sider = [];
if (is_dir(PROJEKT_MAPPE)) {
    $log = laes_json(PROJEKT_LOG, []);
    foreach (scandir(PROJEKT_MAPPE) ?: [] as $f) {
        $sti = PROJEKT_MAPPE . '/' . $f;
        if ($f[0] === '.' || !is_file($sti) || !preg_match('/\.html?$/i', $f)) continue;
        $sider[$f] = ['titel' => projekt_titel($sti, $f), 'tid' => (int)filemtime($sti),
                      'str' => (int)filesize($sti), 'af' => $log[$f]['af'] ?? null];
    }
    uasort($sider, fn($a, $b) => $b['tid'] <=> $a['tid']);
}

$siteFindes = is_file(SITE_JSON);
$siteKopier = site_kopier();
$siteUrl = '../' . basename(SITE_JSON);

side_top('Projekter', 'Hjemmesidens projektsider og site.json. De kommer ikke på søgesiden.', $bruger, 'projekter');
?>

<section class="panel" aria-labelledby="h-upload">
  <h2 id="h-upload">Læg projektsider op</h2>
  <p>Her lægger du sider op til mappen <code>projekter/</code> i roden af webhotellet, fx sider
  lavet i Sidebyggeren. Hjemmesiden linker til dem fra projekt-fliserne. Siderne bliver
  <strong>ikke</strong> indekseret og kommer ikke på søgesiden. Har en side samme navn som en,
  der allerede ligger der, bliver den gamle skiftet ud, og linket er det samme.</p>

<?php if (!$mappeOk): ?>
  <div class="besked fejl-b">
    <p><strong>Mappen findes ikke, eller serveren må ikke skrive i den.</strong></p>
    <p>Søgeportalen leder efter <code><?= h(PROJEKT_MAPPE) ?></code>. Opret mappen <code>projekter</code>
    i roden af webhotellet (ved siden af <code><?= h(basename(__DIR__)) ?></code>) med FTP, og giv den
    samme rettigheder som mappen <code>filer</code>. Ligger den et andet sted, så skriv stien i
    <code>config.php</code> som <code>$PROJEKT_MAPPE</code>.</p>
  </div>
<?php else: ?>
  <form id="uploadForm" method="post" action="projekter.php" enctype="multipart/form-data">
    <?= csrf_felt() ?>
    <label for="filer" class="felt">Vælg HTML-filer</label>
    <input id="filer" name="filer[]" type="file" accept=".html,.htm,text/html" multiple>
    <button class="rolig" type="button" id="vaelgKnap" hidden>Vælg filer</button>
    <div id="dropzone" hidden>eller træk filerne herned</div>
    <p class="hint" id="valgtTekst"></p>
    <div class="filvalg">
      <button class="stor" type="submit" id="sendKnap">Læg siderne op</button>
    </div>
    <p class="hint">Højst <?= h(menneske_str(maks_upload())) ?> pr. fil. Brug små bogstaver og bindestreger
    i filnavnet, fx <code>fotosafari.html</code>.</p>
  </form>
<?php endif; ?>

  <div class="status" id="status" role="status" aria-live="polite">
<?php if ($besked !== ''): ?>
    <div class="besked"><p><?= h($besked) ?></p></div>
<?php endif; ?>
<?php if ($generelFejl !== ''): ?>
    <div class="besked fejl-b"><p><?= h($generelFejl) ?></p></div>
<?php endif; ?>
<?php if ($resultater): ?>
    <ul class="liste" style="margin-top:1rem">
<?php foreach ($resultater as $r): ?>
      <li><span class="hoved">
<?php if ($r['ok']): ?>
        <span class="ok"><?= $r['status'] === 'ny' ? 'Lagt op' : 'Skiftet ud' ?>:</span>
        <span class="t"><?= h($r['titel']) ?></span>
        <span class="m">projekter/<?= h($r['navn']) ?></span>
<?php else: ?>
        <span class="fejl">Ikke lagt op:</span> <span class="t"><?= h($r['navn']) ?></span>
        <span class="m"><?= h(ucfirst($r['fejl'])) ?>.</span>
<?php endif; ?>
      </span></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
  </div>
</section>

<?php if ($siteBesked !== '' || $siteFejl !== ''): ?>
<script>addEventListener("DOMContentLoaded", () => document.getElementById("siteSektion").scrollIntoView());</script>
<?php endif; ?>
<section class="panel" aria-labelledby="h-site" id="siteSektion">
  <h2 id="h-site">Hjemmesidens site.json</h2>
  <p>Al tekst på hjemmesiden ligger i <code>site.json</code> i roden af webhotellet. Gem filen fra
  hjemmesidens redigeringsside, og læg den op her. Den bliver kontrolleret først: er den ikke gyldig,
  bliver den gamle liggende. Den gamle gemmes altid som sikkerhedskopi, så du kan fortryde.</p>
<?php if ($siteFindes): ?>
  <p class="hint">Nuværende: <a href="<?= h($siteUrl) ?>" target="_blank" rel="noopener"><?= h(basename(SITE_JSON)) ?></a>
  · <?= h(menneske_str((int)filesize(SITE_JSON))) ?> · ændret <?= h(dansk_tid((int)filemtime(SITE_JSON))) ?></p>
<?php else: ?>
  <p class="hint">Der ligger ingen <code>site.json</code> i <code><?= h(dirname(SITE_JSON)) ?></code> endnu.</p>
<?php endif; ?>

<?php if ($siteBesked !== ''): ?>
  <div class="besked" role="status" style="margin-bottom:.8rem"><p><?= h($siteBesked) ?></p></div>
<?php endif; ?>
<?php if ($siteFejl !== ''): ?>
  <div class="besked fejl-b" role="alert" style="margin-bottom:.8rem"><p><?= h($siteFejl) ?></p></div>
<?php endif; ?>
  <form id="siteForm" method="post" action="projekter.php" enctype="multipart/form-data">
    <?= csrf_felt() ?>
    <input type="hidden" name="handling" value="site">
    <label for="siteFil" class="felt">Vælg site.json</label>
    <input id="siteFil" name="site" type="file" accept=".json,application/json">
    <button class="rolig" type="button" id="siteVaelg" hidden>Vælg site.json</button>
    <span class="hint" id="siteValgt"></span>
    <div id="siteZone" class="site-zone" hidden>Træk site.json herned – så lægges den op med det samme</div>
    <div class="filvalg">
      <button class="stor" type="submit">Læg site.json op</button>
    </div>
  </form>

<?php if ($siteKopier): ?>
  <details class="filvis">
    <summary>Sikkerhedskopier (<?= count($siteKopier) ?>)</summary>
    <p class="hint">De <?= SITE_KOPIER ?> nyeste gemmes. «Hent tilbage» lægger kopien ind som site.json igen.</p>
    <ul class="liste">
<?php foreach ($siteKopier as $k):
        $ts = DateTime::createFromFormat('Y-m-d_His', substr($k, 0, 17)); ?>
      <li><span class="hoved">
        <span class="t"><?= h($ts ? dansk_tid($ts->getTimestamp()) : $k) ?></span>
        <span class="m"><?= h($k) ?> · <?= h(menneske_str((int)filesize(SITE_BACKUP . '/' . $k))) ?></span>
      </span>
      <form method="post" action="projekter.php" onsubmit="return confirm('Hent site.json tilbage fra denne kopi?')">
        <?= csrf_felt() ?>
        <input type="hidden" name="handling" value="gendan">
        <input type="hidden" name="kopi" value="<?= h($k) ?>">
        <button class="rolig" type="submit">Hent tilbage</button>
      </form></li>
<?php endforeach; ?>
    </ul>
  </details>
<?php endif; ?>
</section>

<style>
.site-zone{border:3px dashed var(--line);border-radius:10px;padding:1.1rem 1rem;text-align:center;
  color:var(--muted);font-size:1rem;margin-top:.7rem}
.site-zone.over{border-color:var(--accent);background:var(--paper-dim);color:var(--ink)}
</style>
<script>
/* Træk site.json ned i feltet, så sendes den med det samme. */
(function(){
  const form = document.getElementById("siteForm");
  const input = document.getElementById("siteFil");
  const zone = document.getElementById("siteZone");
  const vaelg = document.getElementById("siteVaelg"), valgt = document.getElementById("siteValgt");
  input.classList.add("visuelt-skjult"); input.tabIndex = -1;
  form.querySelector('label[for="siteFil"]').classList.add("visuelt-skjult");
  vaelg.hidden = false; zone.hidden = false;
  vaelg.addEventListener("click", () => input.click());
  input.addEventListener("change", () => { valgt.textContent = input.files[0] ? " " + input.files[0].name : ""; });
  ["dragenter","dragover"].forEach(t => zone.addEventListener(t, e => { e.preventDefault(); zone.classList.add("over"); }));
  ["dragleave","drop"].forEach(t => zone.addEventListener(t, e => { e.preventDefault(); zone.classList.remove("over"); }));
  zone.addEventListener("drop", e => {
    const f = Array.from(e.dataTransfer.files).find(x => /\.json$/i.test(x.name));
    if (!f){ zone.textContent = "Det var ikke en .json-fil. Prøv igen."; return; }
    const dt = new DataTransfer(); dt.items.add(f); input.files = dt.files;
    zone.textContent = "Sender " + f.name + " …";
    form.submit();
  });
})();
</script>

<section class="panel" aria-labelledby="h-sider" id="siderSektion">
  <h2 id="h-sider">Sider i projekter/ (<?= count($sider) ?>)</h2>
<?php if (!$sider): ?>
  <p class="tomt">Der ligger ingen sider i mappen endnu.</p>
<?php else: ?>
  <p class="hint" style="margin:0 0 .8rem">Adressen under titlen er den, du skriver i projektets link på hjemmesidens redigeringsside.</p>
  <ul class="liste">
<?php foreach ($sider as $navn => $s): ?>
    <li><span class="hoved">
      <a class="t" href="<?= h(PROJEKT_URL . rawurlencode($navn)) ?>" target="_blank" rel="noopener"><?= h($s['titel']) ?></a>
      <span class="m">projekter/<?= h($navn) ?> · <?= h(menneske_str($s['str'])) ?> · <?= h(dansk_tid($s['tid'])) ?><?= $s['af'] ? ' · ' . h($s['af']) : '' ?></span>
    </span>
    <form method="post" action="projekter.php" onsubmit="return confirm('Slet <?= h(addslashes($navn)) ?>? Siden lægges i papirkurven.')">
      <?= csrf_felt() ?>
      <input type="hidden" name="handling" value="slet">
      <input type="hidden" name="fil" value="<?= h($navn) ?>">
      <button class="slet" type="submit" aria-label="Slet <?= h($navn) ?>">Slet</button>
    </form></li>
<?php endforeach; ?>
  </ul>
<?php endif; ?>
</section>

<?php if ($mappeOk): ?>
<script>
/* Filerne sendes én ad gangen, så man kan se, hvordan det går med hver enkelt
   (samme fremgangsmåde som på upload-siden). */
(function(){
  const form = document.getElementById("uploadForm");
  const input = document.getElementById("filer");
  const zone = document.getElementById("dropzone");
  const knap = document.getElementById("sendKnap");
  const valgt = document.getElementById("valgtTekst");
  const status = document.getElementById("status");
  const csrf = form.querySelector('input[name="csrf"]').value;
  const MAKS = <?= (int)maks_upload() ?>;
  let filer = [];

  const vaelg = document.getElementById("vaelgKnap");
  input.classList.add("visuelt-skjult");
  form.querySelector('label[for="filer"]').classList.add("visuelt-skjult");
  input.tabIndex = -1;
  vaelg.hidden = false; zone.hidden = false;
  vaelg.addEventListener("click", () => input.click());

  function saetFiler(liste){
    filer = Array.from(liste).filter(f => /\.html?$/i.test(f.name));
    if (!filer.length){ valgt.textContent = ""; return; }
    const navne = filer.slice(0, 5).map(f => f.name).join(", ") + (filer.length > 5 ? " …" : "");
    valgt.textContent = (filer.length === 1 ? "1 fil valgt: " : filer.length + " filer valgt: ") + navne;
  }
  input.addEventListener("change", () => saetFiler(input.files));

  ["dragenter","dragover"].forEach(t => zone.addEventListener(t, e => { e.preventDefault(); zone.classList.add("over"); }));
  ["dragleave","drop"].forEach(t => zone.addEventListener(t, e => { e.preventDefault(); zone.classList.remove("over"); }));
  zone.addEventListener("drop", e => {
    saetFiler(e.dataTransfer.files);
    if (!filer.length) valgt.textContent = "Der var ingen HTML-filer i det, du trak herned.";
  });

  function el(tag, cls, tekst){
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    if (tekst !== undefined) e.textContent = tekst;
    return e;
  }

  function send(fil, li){
    return new Promise(resolve => {
      const hoved = li.querySelector(".hoved");
      const bar = el("progress"); bar.max = 100; bar.value = 0;
      bar.setAttribute("aria-label", "Upload af " + fil.name);
      li.appendChild(bar);

      function slut(r){
        bar.remove();
        hoved.innerHTML = "";
        if (r.ok){
          hoved.append(el("span","ok", r.status === "ny" ? "Lagt op: " : "Skiftet ud: "),
                       el("span","t", r.titel), el("span","m", "projekter/" + r.navn));
        } else {
          hoved.append(el("span","fejl","Ikke lagt op: "), el("span","t", fil.name),
                       el("span","m", (r.fejl||"ukendt fejl").replace(/^./, c => c.toUpperCase()) + "."));
        }
        resolve(r);
      }

      if (fil.size > MAKS){
        slut({ok:false, fejl:"filen er større end serveren tillader"}); return;
      }
      const fd = new FormData();
      fd.append("csrf", csrf);
      fd.append("filer[]", fil, fil.name);
      const x = new XMLHttpRequest();
      x.open("POST", "projekter.php?ajax=1");
      x.upload.onprogress = e => { if (e.lengthComputable) bar.value = Math.round(e.loaded / e.total * 100); };
      x.onload = () => { let r; try { r = JSON.parse(x.responseText); } catch(e){ r = {ok:false, fejl:"serveren svarede ikke som ventet"}; } slut(r); };
      x.onerror = () => slut({ok:false, fejl:"forbindelsen blev afbrudt"});
      x.send(fd);
    });
  }

  form.addEventListener("submit", async e => {
    e.preventDefault();
    if (!filer.length){ valgt.textContent = "Vælg først en eller flere filer."; return; }
    knap.disabled = true; input.disabled = true;
    status.innerHTML = "";
    const ul = el("ul","liste"); ul.style.marginTop = "1rem";
    status.appendChild(ul);
    const linjer = filer.map(f => {
      const li = el("li"); const h = el("span","hoved");
      h.append(el("span","t", f.name), el("span","m","venter …"));
      li.appendChild(h); ul.appendChild(li); return li;
    });
    let ok = 0;
    for (let i = 0; i < filer.length; i++){
      linjer[i].querySelector(".m").textContent = "sendes …";
      const r = await send(filer[i], linjer[i]);
      if (r.ok) ok++;
    }
    status.insertBefore(el("p", ok === filer.length ? "ok" : "advarsel",
      ok + " af " + filer.length + (filer.length === 1 ? " side" : " sider") + " er lagt op."), ul);
    knap.disabled = false; input.disabled = false; input.value = ""; filer = []; valgt.textContent = "";

    /* Hent den nye liste over sider i mappen. */
    try{
      const svar = await fetch("projekter.php", {credentials: "same-origin"});
      const ny = new DOMParser().parseFromString(await svar.text(), "text/html").getElementById("siderSektion");
      if (ny) document.getElementById("siderSektion").replaceWith(ny);
    }catch(e){}
  });
})();
</script>
<?php endif; ?>
<?php side_bund();
