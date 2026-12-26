<?php
/* =========================================================================
   Portalen · forsiden og de to ekstra sider
   Fortæller om projektet «Lokalhistorie på tværs af generationer» og viser
   udvalgte filer. Teksten, de udvalgte filer og linket til den fælles
   søgeportal rettes på admin-siden og gemmes i data/forside.json.
   index.php?side=2 og ?side=3 er de ekstra sider (fanerne øverst). De ser ud
   som forsiden, men har deres egen tekst og viser ikke udvalgte filer.
   Filerne hentes fra data/indeks.json ligesom søgesiden.
   Du skal normalt ikke rette i denne fil.
   ========================================================================= */

require __DIR__ . '/faelles.php';

const ANTAL_NYE = 6;     // vises, når der ikke er valgt filer til forsiden

const TYPE_NAVNE = [
    'Text'                => ['Tekst', 'Tekst'],
    'Image'               => ['Billede', 'Billeder'],
    'Sound'               => ['Lyd', 'Lyd'],
    'MovingImage'         => ['Video', 'Video'],
    'Collection'          => ['Samling', 'Samlinger'],
    'InteractiveResource' => ['Interaktiv', 'Interaktivt'],
    'Event'               => ['Begivenhed', 'Begivenheder'],
    'Henvisning'          => ['Henvisning', 'Henvisninger'],
];
const TYPE_RAEKKEFOELGE = ['Text', 'Image', 'Sound', 'MovingImage'];

function typenavn(string $t, bool $flertal = false): string
{
    return TYPE_NAVNE[$t][$flertal ? 1 : 0] ?? $t;
}

/* Enkle stregtegninger pr. type. Bruges, når en fil ikke har et lille billede. */
function type_ikon(string $t): string
{
    $s = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" '
       . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
    switch ($t) {
        case 'Image':
            return $s . '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/>'
                 . '<path d="M4 18l5-5 4 4 3-3 4 4"/></svg>';
        case 'Sound':
            return $s . '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/>'
                 . '<rect x="17" y="14" width="4" height="6" rx="1.5"/></svg>';
        case 'MovingImage':
            return $s . '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M10 9.5v5l4.5-2.5z"/></svg>';
        default:
            return $s . '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4"/><path d="M9 12h6M9 15h6M9 18h4"/></svg>';
    }
}

/* Linket går gennem vis.php, som tæller klikket og sender videre.
   Egne filer får ?hjem= med, så deres Hjem-knap fører tilbage hertil.
   Adressen regnes ud, hver gang siden vises, så mappen kan flyttes. */
function post_link(array $p, string $navn): string
{
    $hjem = (string)($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    return 'vis.php?f=' . rawurlencode($navn) . (empty($p['link']) ? '&hjem=' . rawurlencode($hjem) : '');
}

function kort_tekst(string $s, int $max = 200): string
{
    $s = trim(preg_replace('/\s+/u', ' ', $s));
    return mb_strlen($s, 'UTF-8') > $max ? rtrim(mb_substr($s, 0, $max, 'UTF-8')) . ' …' : $s;
}

/* ---- Data ---------------------------------------------------------------- */

/* Hvilken side? 1 er forsiden. En side, der ikke er klar, kan kun ses af dem,
   der er logget ind. Alle andre sendes til forsiden. */
$fs     = forside_indstillinger();
$sideNr = 1;
$kladde = false;
if (isset($_GET['side']) && $_GET['side'] !== '1') {
    foreach (EKSTRA_SIDER as $nr) {
        if ($_GET['side'] === (string)$nr) $sideNr = $nr;
    }
    $kladde = $sideNr !== 1 && !side_er_klar($fs['sider'][$sideNr]);
    if ($sideNr === 1 || ($kladde && !er_logget_ind_stille())) {
        header('Location: index.php', true, 302);
        exit;
    }
}

tael_besoeg($sideNr === 1 ? 'forside' : 'sider');
$indeks  = hent_indeks();
$poster  = $indeks['poster'];
$ind     = indstillinger();
$uploads = laes_json(UPLOAD_LOG, []);

if ($sideNr === 1) {
    $overskrift = $fs['overskrift'] !== '' ? $fs['overskrift'] : $ind['titel'];
    $tekst      = $fs['tekst'];
    $sideTitel  = $ind['titel'];
} else {
    $side       = $fs['sider'][$sideNr];
    $fane       = $side['fane'] !== '' ? $side['fane'] : 'Side ' . $sideNr;
    $overskrift = $side['overskrift'] !== '' ? $side['overskrift'] : $fane;
    $tekst      = $side['tekst'];
    $sideTitel  = $fane . ' · ' . $ind['titel'];
}

/* Kun på forsiden: Udvalgte filer i den rækkefølge, de er valgt. Er der ingen, vises de nyeste. */
$kort = [];
foreach ($sideNr === 1 ? $fs['udvalgte'] : [] as $navn) {
    if (isset($poster[$navn])) $kort[] = ['p' => $poster[$navn], 'navn' => $navn];
}
$erUdvalgte = (bool)$kort;
if (!$kort && $sideNr === 1) {
    $nye = [];
    foreach ($poster as $navn => $p) {
        $tid = (int)($uploads[$navn]['tid'] ?? 0);
        if ($tid === 0) $tid = (int)@filemtime(FIL_MAPPE . '/' . $navn);
        $nye[] = ['tid' => $tid, 'p' => $p, 'navn' => (string)$navn];
    }
    usort($nye, fn($a, $b) => $b['tid'] <=> $a['tid']);
    $kort = array_slice($nye, 0, ANTAL_NYE);
}

/* De typer, der findes i portalen, til knapperne «Se alt af én slags». */
$typerIAlt = [];
foreach ($poster as $p) {
    $t = (string)($p['type'] ?? '');
    if ($t !== '') $typerIAlt[$t] = ($typerIAlt[$t] ?? 0) + 1;
}
$typeOrden = array_values(array_unique(array_merge(
    array_values(array_filter(TYPE_RAEKKEFOELGE, fn($t) => isset($typerIAlt[$t]))),
    array_keys($typerIAlt)
)));

header('Content-Type: text/html; charset=utf-8');
header('Referrer-Policy: same-origin');
?><!DOCTYPE html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($sideTitel) ?></title>
<meta name="description" content="<?= h($sideTitel . ($ind['undertitel'] !== '' ? ' · ' . $ind['undertitel'] : '')) ?>">
<style>
/* Portalens farver er byggernes egne (builder-standard afsnit 3), så portalen
   ligner værktøjerne og kan kendes fra den fælles søgeportal.
   Alle størrelser i rem, så A/A+/A++ virker. */
html{font-size:100%}
html[data-tekst="stor"]{font-size:112.5%}
html[data-tekst="storst"]{font-size:125%}
:root{
  --accent:#9A4630;--accent-moerk:#82392A;
  --paper:#F6F1E4;--paper-dim:#EDE7D8;--surface:#FBF8EF;--ink:#211E19;
  --line:#CBC2A8;--muted:#5F5A4B;--moss:#47543C;--scene:#211E19;--scene-tekst:#EDE7D8;
  --serif:Georgia,"Iowan Old Style","Palatino Linotype",Palatino,serif;
  --sans:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
@media (prefers-contrast:more){:root{--accent:#6F2F1F;--ink:#000;--muted:#2E2A22;--line:#8F8670}}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{background:var(--paper);color:var(--ink);font-family:var(--sans);font-size:1.15rem;line-height:1.65;
  -webkit-text-size-adjust:100%}
a{color:var(--accent)}
a:focus-visible,button:focus-visible,input:focus-visible{outline:3px solid var(--accent);outline-offset:2px}
h1,h2,h3{font-family:var(--serif);line-height:1.2;color:var(--ink)}
.bredde{max-width:1100px;margin:0 auto;padding-left:1.25rem;padding-right:1.25rem}
.visuelt-skjult{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;
  clip:rect(0 0 0 0);white-space:nowrap;border:0}
.spring{position:absolute;left:1rem;top:-10rem;background:#fff;color:var(--ink);padding:.6rem 1rem;border-radius:8px;z-index:10}
.spring:focus{top:1rem}

/* ---- Båndet øverst ---- */
.top{background:var(--scene);color:var(--scene-tekst)}
.top .bredde{display:flex;align-items:center;justify-content:space-between;gap:.8rem 1.5rem;flex-wrap:wrap;
  padding-top:.9rem;padding-bottom:.9rem}
.maerke{display:flex;align-items:center;gap:.8rem;color:var(--surface);text-decoration:none}
.maerke .m{flex:0 0 auto;width:2.8rem;height:2.8rem;border-radius:8px;background:var(--accent);color:var(--surface);
  display:flex;align-items:center;justify-content:center;font-family:var(--serif);font-weight:bold;font-size:1.15rem}
.maerke .navn{display:block;font-family:var(--serif);font-size:1.3rem;font-weight:bold;line-height:1.2}
.maerke .sted{display:block;font-size:.95rem;color:#D9D1BD}
.top nav ul{list-style:none;margin:0;padding:0;display:flex;align-items:center;gap:.4rem 1.2rem;flex-wrap:wrap}
.top nav a{color:var(--surface);display:inline-flex;align-items:center;min-height:44px}
.top nav a[aria-current="page"]{font-weight:bold;text-decoration:none;box-shadow:inset 0 -4px 0 #D9836A}
.top a:focus-visible,.top button:focus-visible{outline-color:var(--surface)}
.tekststr{display:flex;align-items:center;gap:.4rem}
.tekststr button{font-family:var(--sans);background:transparent;color:var(--surface);border:2px solid #6B6455;
  border-radius:8px;min-width:44px;min-height:44px;padding:0 .5rem;cursor:pointer;line-height:1}
.tekststr button:nth-of-type(1){font-size:.95rem}
.tekststr button:nth-of-type(2){font-size:1.15rem}
.tekststr button:nth-of-type(3){font-size:1.35rem}
.tekststr button:hover{border-color:var(--surface)}
.tekststr button[aria-pressed="true"]{background:var(--surface);border-color:var(--surface);color:var(--ink)}

/* ---- Indgangen: tekst til venstre, søgning til højre ---- */
.indgang{padding:3.2rem 0 3rem;border-bottom:2px solid var(--line)}
.indgang .bredde{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:2.5rem;align-items:start}
.indgang h1{font-size:clamp(2rem,4.6vw,3.2rem);margin:0 0 1.1rem;max-width:20ch}
.tekst{max-width:62ch}
.tekst p{margin:0 0 1rem}
.tekst h2{font-size:1.5rem;margin:1.6rem 0 .5rem}
.tekst ul{margin:0 0 1rem;padding-left:1.4rem}
.tekst li{margin:.2rem 0}
.soegkort{background:var(--surface);border:2px solid var(--line);border-top:6px solid var(--accent);
  border-radius:10px;padding:1.4rem}
.soegkort h2{font-size:1.4rem;margin:0 0 .3rem}
.soegkort p{margin:0 0 1rem;color:var(--muted);font-size:1.02rem}
.soegkort label{display:block;font-weight:bold;margin-bottom:.35rem}
.soegkort input{width:100%;font-family:inherit;font-size:1.15rem;min-height:3.2rem;padding:.5rem .8rem;
  border:2px solid #8F8670;border-radius:8px;background:#fff;color:var(--ink)}
.soegkort button{margin-top:.7rem;width:100%;font-family:inherit;font-size:1.15rem;font-weight:bold;min-height:3.2rem;
  border:0;border-radius:8px;background:var(--accent);color:var(--surface);cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:.5rem}
.soegkort button:hover{background:var(--accent-moerk)}
.soegkort button svg{width:1.3rem;height:1.3rem}
.typer{list-style:none;margin:1.1rem 0 0;padding:0;display:flex;flex-wrap:wrap;gap:.5rem}
.typer a{display:inline-flex;align-items:center;min-height:2.8rem;padding:0 1rem;border:2px solid var(--line);
  border-radius:8px;background:#fff;color:var(--ink);text-decoration:none;font-size:1rem}
.typer a:hover{border-color:var(--accent)}
.status{margin:1rem 0 0;color:var(--muted);font-size:.98rem}

.kladde{background:var(--surface);border-left:5px solid var(--accent);padding:.8rem 1rem;margin:0 0 1.2rem}

/* ---- Udvalgt ---- */
.sektion{padding:3rem 0}
.sektion h2{font-size:2rem;margin:0 0 .4rem}
.forklaring{color:var(--muted);margin:0 0 1.8rem;max-width:60ch}
.kortliste{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1.4rem}
.kort{position:relative;display:flex;flex-direction:column;background:var(--surface);border:2px solid var(--line);
  border-radius:10px;overflow:hidden;height:100%}
.kort:hover{border-color:var(--accent)}
.kort:focus-within{outline:3px solid var(--accent);outline-offset:2px}
.kort .flade{height:10rem;background:var(--paper-dim);display:flex;align-items:center;justify-content:center;color:var(--moss)}
.kort .flade svg{width:3rem;height:3rem}
.kort .flade img{width:100%;height:100%;object-fit:cover;display:block}
.kort .ind{padding:1rem 1.2rem 1.3rem;display:flex;flex-direction:column;gap:.35rem;flex:1 1 auto}
.kort .slags{font-size:.88rem;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;color:var(--moss)}
.kort h3{font-size:1.3rem;margin:0}
.kort h3 a{color:var(--ink);text-decoration:none}
.kort h3 a::after{content:"";position:absolute;inset:0}
.kort h3 a:focus-visible{outline:none}
.kort p{margin:0;font-size:1rem}
.kort .fra{color:var(--muted);font-size:.95rem;margin-top:auto;padding-top:.5rem}
.alle{margin:2rem 0 0}
.knap{display:inline-flex;align-items:center;min-height:3.2rem;padding:0 1.4rem;border-radius:8px;
  background:var(--accent);color:var(--surface);font-weight:bold;text-decoration:none}
.knap:hover{background:var(--accent-moerk)}
.knap-kant{display:inline-flex;align-items:center;min-height:3.2rem;padding:0 1.4rem;border-radius:8px;
  border:2px solid var(--accent);color:var(--accent);font-weight:bold;text-decoration:none;background:#fff}
.knap-kant:hover{background:var(--accent);color:var(--surface)}

/* ---- Videre til den fælles søgeportal ---- */
.videre{background:var(--moss);color:#F4F1E8}
.videre .bredde{display:flex;justify-content:space-between;align-items:center;gap:1.2rem 2rem;flex-wrap:wrap;
  padding-top:2.4rem;padding-bottom:2.4rem}
.videre h2{color:#fff;font-size:1.7rem;margin:0 0 .3rem}
.videre p{margin:0;max-width:56ch}
.videre a{display:inline-flex;align-items:center;min-height:3.2rem;padding:0 1.4rem;border-radius:8px;
  background:#fff;color:var(--moss);font-weight:bold;text-decoration:none}
.videre a:focus-visible{outline-color:#fff}

/* ---- Fod ---- */
.fod{background:var(--scene);color:var(--scene-tekst);padding:2.2rem 0 2.6rem;font-size:1rem}
.fod .bredde{display:flex;justify-content:space-between;gap:1rem 3rem;flex-wrap:wrap}
.fod strong{color:var(--surface);font-family:var(--serif);font-size:1.15rem}
.fod p{margin:.3rem 0 0;max-width:60ch}
.fod a{color:var(--surface)}
.fod a:focus-visible{outline-color:var(--surface)}

@media (max-width:900px){
  .indgang .bredde{grid-template-columns:1fr;gap:2rem}
  .kortliste{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:560px){
  .indgang{padding:2rem 0}
  .kortliste{grid-template-columns:1fr}
  .bredde{padding-left:1rem;padding-right:1rem}
  .sektion h2{font-size:1.7rem}
}
</style>
</head>
<body>
<a class="spring" href="#indhold">Spring til indholdet</a>

<header class="top">
<div class="bredde">
  <a class="maerke" href="index.php">
    <span class="m" aria-hidden="true">LG</span>
    <span>
      <span class="navn"><?= h($ind['titel']) ?></span>
      <?php if ($ind['undertitel'] !== ''): ?><span class="sted"><?= h($ind['undertitel']) ?></span><?php endif; ?>
    </span>
  </a>
  <nav aria-label="Portalen">
    <ul>
      <?= portal_faner($sideNr) ?>

      <li><a href="soeg.php">Søg</a></li>
      <?php if ($fs['sbtv_url'] !== ''): ?><li><a href="<?= h($fs['sbtv_url']) ?>">Fælles søgeportal</a></li><?php endif; ?>
      <li class="tekststr" role="group" aria-label="Tekststørrelse">
        <button type="button" data-str="normal" aria-pressed="true" aria-label="Normal tekststørrelse">A</button>
        <button type="button" data-str="stor" aria-pressed="false" aria-label="Større tekst">A+</button>
        <button type="button" data-str="storst" aria-pressed="false" aria-label="Størst tekst">A++</button>
      </li>
    </ul>
  </nav>
</div>
</header>

<main id="indhold">

<section class="indgang" aria-labelledby="hoved">
<div class="bredde">
  <div>
    <?php if ($kladde): ?><p class="kladde"><strong>Kladde:</strong> Kun du, der er logget ind, kan se siden. Fanen kommer frem, når den har både et navn og en tekst.</p><?php endif; ?>
    <h1 id="hoved"><?= h($overskrift) ?></h1>
    <div class="tekst">
      <?php if (trim($tekst) !== ''): ?>
        <?= vis_tekst($tekst) ?>
      <?php else: ?>
        <p>Her kommer en tekst om projektet. Den skrives på admin-siden under <strong><?= $sideNr === 1 ? 'Forsiden' : 'Side ' . $sideNr ?></strong>.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="soegkort">
    <h2>Find i portalen</h2>
    <p>Søg i vejledninger, eksempler og fortællinger fra projektet.</p>
    <form action="soeg.php" method="get" role="search">
      <label for="q">Hvad leder du efter?</label>
      <input id="q" name="q" type="search" autocomplete="off">
      <button type="submit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5L21 21"/></svg>
        Søg
      </button>
    </form>
    <?php if ($typeOrden): ?>
    <nav aria-label="Se alt af én slags">
      <ul class="typer">
        <?php foreach ($typeOrden as $t): ?>
          <li><a href="<?= h('soeg.php?type=' . rawurlencode($t)) ?>"><?= h(typenavn($t, true)) ?> (<?= (int)$typerIAlt[$t] ?>)</a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <?php endif; ?>
    <p class="status">Portalen rummer <?= count($poster) === 1 ? '1 fil' : count($poster) . ' filer' ?>.</p>
  </div>
</div>
</section>

<?php if ($kort): ?>
<section class="sektion" aria-labelledby="udvalgt-titel">
<div class="bredde">
  <h2 id="udvalgt-titel"><?= $erUdvalgte ? 'Udvalgt' : 'Nyt i portalen' ?></h2>
  <p class="forklaring"><?= $erUdvalgte ? 'Et udvalg af det, projektet har lavet.' : 'Det seneste, der er lagt op.' ?></p>
  <ul class="kortliste">
  <?php foreach ($kort as $k):
      $p = $k['p'];
      $t = (string)($p['type'] ?? '');
      $ekstern = (string)($p['link'] ?? '') !== '';
      $thumb = (string)($p['thumb'] ?? '');
      if ($thumb !== '' && !is_file(THUMB_MAPPE . '/' . $thumb)) $thumb = '';
      $fra = trim((string)($p['creator'] ?? ''));
  ?>
    <li>
    <article class="kort">
      <?php if ($thumb !== ''): ?>
      <div class="flade"><img src="<?= h('filer/thumbs/' . rawurlencode($thumb)) ?>" alt="" loading="lazy"></div>
      <?php else: ?>
      <div class="flade"><?= type_ikon($t) ?></div>
      <?php endif; ?>
      <div class="ind">
        <?php if ($t !== ''): ?><span class="slags"><?= h(typenavn($t)) ?></span><?php endif; ?>
        <h3><a href="<?= h(post_link($p, $k['navn'])) ?>"<?= $ekstern ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= h((string)($p['title'] ?? $k['navn'])) ?><?= $ekstern ? '<span class="visuelt-skjult"> (åbner i et nyt vindue)</span>' : '' ?></a></h3>
        <?php if (!empty($p['description'])): ?><p><?= h(kort_tekst((string)$p['description'])) ?></p><?php endif; ?>
        <?php if ($fra !== ''): ?><span class="fra"><?= h($fra) ?></span><?php endif; ?>
      </div>
    </article>
    </li>
  <?php endforeach; ?>
  </ul>
  <p class="alle"><a class="knap-kant" href="soeg.php">Se alt i portalen</a></p>
</div>
</section>
<?php endif; ?>

<?php if ($fs['sbtv_url'] !== ''): ?>
<section class="videre" aria-labelledby="videre-titel">
<div class="bredde">
  <div>
    <h2 id="videre-titel">Foreningernes historier</h2>
    <p>Lokalhistorierne, som foreningerne har lavet med værktøjerne, ligger i den fælles søgeportal.</p>
  </div>
  <a href="<?= h($fs['sbtv_url']) ?>"><?= h($fs['sbtv_tekst'] !== '' ? $fs['sbtv_tekst'] : 'Gå til den fælles søgeportal') ?></a>
</div>
</section>
<?php endif; ?>

</main>

<footer class="fod">
<div class="bredde">
  <div>
    <strong><?= h($ind['titel']) ?></strong>
    <?php if ($ind['undertitel'] !== ''): ?><p><?= h($ind['undertitel']) ?></p><?php endif; ?>
    <p>Alle filer er selvstændige og virker også uden internet, når de er gemt på din egen computer.</p>
  </div>
  <div>
    <p><a href="soeg.php">Søg i portalen</a></p>
    <p><a href="upload.php">Log ind</a></p>
  </div>
</div>
</footer>

<script>
/* Tekststørrelse A / A+ / A++ — huskes på tværs af forside og søgeside. */
(function(){
  const knapper = document.querySelectorAll(".tekststr button");
  function saet(v, gem){
    if (v && v !== "normal"){ document.documentElement.setAttribute("data-tekst", v); }
    else { document.documentElement.removeAttribute("data-tekst"); v = "normal"; }
    knapper.forEach(k => k.setAttribute("aria-pressed", String(k.dataset.str === v)));
    if (gem){ try{ localStorage.setItem("lokalhist-tekst", v); }catch(e){} }
  }
  let gemt = null;
  try{ gemt = localStorage.getItem("lokalhist-tekst"); }catch(e){}
  if (gemt) saet(gemt, false);
  knapper.forEach(k => k.addEventListener("click", () => saet(k.dataset.str, true)));
})();
</script>
</body>
</html>
