<?php
/* =========================================================================
   Skovapps · Søgeportal — projektsider
   Læg HTML-sider op i mappen projekter/ i roden af webhotellet, hvor det lille
   CMS (skovapps.dk) henter dem. Siderne kommer IKKE på søgesiden og bliver ikke
   indekseret. En side med samme navn som en eksisterende erstatter den gamle.
   Slettede sider lægges i data/papirkurv/. Kun for superadmins, fordi siderne
   lægges uden for søgeportalens egen mappe.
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $laengde = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    if (empty($_POST) && empty($_FILES) && $laengde > 0) {
        $generelFejl = 'Det du sendte var større end serveren tillader ('
                     . menneske_str(maks_upload()) . '). Læg færre eller mindre filer op ad gangen.';
    } elseif (!csrf_ok()) {
        $generelFejl = 'Siden var udløbet. Genindlæs siden og prøv igen.';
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

side_top('Projektsider', 'Sider til hjemmesidens projekter. De kommer ikke på søgesiden.', $bruger, 'projekter');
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
