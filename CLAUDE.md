# CLAUDE.md – Retningslinjer for dette repo

Denne fil læser Claude automatisk hver gang vi starter. Den er repoets "husregler".

## Hvad er dette repo?

Samling af selvstændige builder-værktøjer til lokalhistorie og formidling. Hver builder er en webapp i **én enkelt HTML-fil** (singlefile), som genererer endnu en selvstændig HTML-fil (fx en e-bog, et fotoalbum eller en lydfortælling).

Værktøjerne bruges af frivillige og ældre brugere, så de skal være enkle, robuste og lette at forstå.

## Grundregler

- **Én fil pr. builder.** HTML, CSS og JavaScript ligger i samme fil.
- **Ingen eksterne afhængigheder.** Ingen CDN-links, ingen frameworks, ingen byggeprocesser, ingen internetforbindelse nødvendig. Alt skal virke offline. Undtagelserne er det, et værktøj selv skal hente eller vise: Piwigo Albumbygger og Galleriarkiv (`tools/galleriarkiv.html`) henter fra galleriet og skal ligge på dets adresse, Mediekort viser YouTube-videoer, Vejledningsbygger kan vise videoer fra YouTube, Vimeo og Screenpal, Byvandring · Bygger viser kortbilleder fra OpenStreetMap og Esri og slår adresser op hos Nominatim og Photon (kortprogrammet Leaflet ligger inde i filen, så tekst, billeder og lyd virker uden net), og Søgeindeks · Online (`sbtv/`) kører med PHP på webhotellet.
- **Langtidsholdbarhed først.** Brug almindelig, standardiseret HTML, CSS og JavaScript. Undgå nye eller eksperimentelle funktioner, som måske forsvinder. Filerne skal kunne åbnes om mange år.
- **Tilgængelighed.** Stor og letlæselig skrift, høj kontrast, tydelige knapper, god tastaturnavigation, meningsfulde alt-tekster og semantisk HTML. Sigt mod WCAG 2.2 AA.
- **Følg `builder-standard.md`.** Den er den fælles specifikation. Hvis en opgave strider mod standarden, så sig det, før du ændrer noget.

## Sprog og tone

- Al tekst i brugerfladen, kommentarer, README-filer og commit-beskeder skrives på **dansk**.
- Brug et enkelt, venligt og letforståeligt sprog. Undgå fagjargon, eller forklar den kort.
- Når du forklarer noget for mig, så skriv, som om jeg er en nysgerrig ikke-programmør: konkret og uden for mange forkortelser.

## Sådan arbejder vi

- **Spørg før du antager.** Er en opgave uklar, så stil et kort spørgsmål først.
- **Én ting ad gangen.** Hold ændringer små og afgrænsede, så jeg kan gennemse dem i GitHub Desktop.
- **Gennemgå før du retter.** Når jeg beder om en gennemgang, så giv en liste over afvigelser og ret ikke noget, før jeg har sagt til.
- **Bevar det eksisterende.** Omskriv ikke store dele af en fil uden at spørge. Ændr kun det, opgaven kræver.
- **Fortæl hvad du har ændret.** Slut hver opgave med en kort oversigt: hvilke filer, hvad der er ændret, og hvad jeg bør teste.
- **Ingen sletning uden at spørge.** Slet eller omdøb aldrig filer uden min godkendelse.
- **Commits** skrives på dansk med en kort, beskrivende besked (fx "Ret kontrast på knapper i Album-bygger").

## Fast arbejdsgang

1. Arbejdet laves på arbejdsgrenen og afprøves i en browser.
2. Ændringen gemmes (commit) og skubbes op (push).
3. Spørg: "Skal jeg lave pull request og flette?" Først når jeg siger ja, laves pull request til `main`, som flettes. Tjek bagefter, at ændringen er kommet med på `main`.
4. Mind mig om at hente med Fetch og Pull i GitHub Desktop og **aldrig bruge Force push**. Force push har én gang overskrevet arbejde på `main`.

### To måder at arbejde på, og to computere

- **I skyen** (Claude i browseren, fx fra Chromebook'en med ChromeOS Flex): Claude arbejder på en kopi i skyen på sin egen arbejdsgren, gemmer og skubber op og laver pull request, når jeg siger ja. GitHub Desktop findes ikke til ChromeOS, så her fletter jeg på github.com i browseren og prøver filerne ved at hente dem og åbne dem i Chrome. På MacBook Air'en henter jeg bagefter resultatet med Fetch og Pull i GitHub Desktop.
- **Lokalt** (Claude Desktop på min MacBook Air, med repo-mappen valgt): Claude arbejder direkte i filerne på min Mac. Jeg laver en ny gren i GitHub Desktop, før vi begynder, og prøver ændringerne ved at åbne filerne i browseren. Commit, push og pull request laver jeg normalt selv i GitHub Desktop. Claude må gerne gøre det, hvis jeg beder om det. Arbejd aldrig direkte på `main`.
- **Gyldne regler med to computere:** Hent altid først (Fetch og Pull), før arbejdet begynder. Gem og skub op, når arbejdet er færdigt, så den anden computer kan hente det. Den gamle iMac er taget ud af brug. Arbejd kun ét sted ad gangen på den samme gren. Aldrig Force push.
- **Lokalt skal Claude** begynde med at tjekke, at jeg står på en arbejdsgren og har det nyeste fra `main`, og ellers sige det, før der ændres noget.

## Det skal følge med, når noget ændres

- **En bygger eller et værktøj ændres:** tæl versionsnummeret op, og ret `oversigt.md` og `bygger-dash.html`.
- **Filformatet ændres:** tæl `builderVersion` op (byggeren afviser filer med et lavere tal), og tjek "Ting der hænger sammen" nedenfor.
- **Standarden ændres:** tæl versionen i `builder-standard.md` op, skriv i ændringsloggen, og ret versionsnummeret i `oversigt.md`.
- **Noget større kommer til eller bliver afsluttet** (en ny bygger, en ny forening, et åbent spørgsmål der bliver afklaret): ret `projekt-resume.md`.
- **Nyt tema eller ny udgiver:** skrives først i standarden og kopieres derefter uændret til alle byggere. En ny udgiver skal også i Metadata-hjælper og i `sbtv/data/foreninger.json`.

## Test

Efter en ændring skal du beskrive, hvordan jeg selv kan afprøve den i browseren: hvilken fil jeg åbner, og hvad jeg skal klikke på for at se, at det virker.

## Filnavne og struktur

- Filnavne med små bogstaver og bindestreger, uden æ, ø og å (fx `album-bygger.html`).
- Byggere hedder `navn-bygger.html` og ligger øverst i repoet. Værktøjer ligger i `tools/`. SFB-afspilleren ligger i sin egen, selvstændige mappe `afspiller/`, fordi en app på hjemmeskærmen skal have flere filer, og fordi den kan blive sit eget projekt. Den må ikke bruge filer fra resten af repoet. Pengeskab ligger også i sin egen mappe `pengeskab/` (værktøjet og arket), fordi det ikke handler om lokalhistorie. Der står ikke versionsnummer i filnavnene, så adressen er den samme fra version til version.
- `oversigt.md` er overblikket over alle byggere og værktøjer med versioner og filformater.
- Dokumentation skrives i Markdown.
- Min Mac skelner ikke mellem store og små bogstaver i filnavne. En omdøbning, der kun ændrer store og små bogstaver (fx `claude.md` til `CLAUDE.md`), kan derfor ikke ses i GitHub Desktop og skal laves af Claude.

## Ting der hænger sammen

- **Den frie udgave** (`fri/`) laves af opskriften `fri/lav-fri-udgave.py` ud fra de almindelige byggere. Når en bygger eller Søgeside · Bygger ændres, køres opskriften igen (`python3 fri/lav-fri-udgave.py`), så den frie udgave følger med. Ret aldrig i de lavede filer i `fri/` i hånden. Kun `fri/index.html`, `fri/LAES-MIG.md`, startsiderne `fri/kom-i-gang-album.html` og `fri/kom-i-gang-lyd.html`, telefon-vejledningen `fri/kom-i-gang-album-telefon.html` (lavet med Vejledningsbyggeren og ikke med i zip-filerne) og huskesedlerne `fri/vejledning-*.html` er skrevet i hånden. Manuskripterne til screencasts ligger i `vejledninger/`. Ændres en bygger, så trinene ikke passer længere, skal huskesedlen og manuskriptet rettes med. Opskriften laver også `fri/lokalhistorier-fri-udgave.zip`, som kan hentes fra forsiden, så kør den igen, også når forsiden eller vejledningen er rettet.

- `tools/rtv-arbejdsliste.html` og `sbtv/rtv-skabelon.html` laves af `tools/lav-rtv-arbejdsliste.py` ud fra det offentlige `roskilde-tv-videoarkiv.html`. Når arkivet opdateres, køres opskriften igen. `sbtv/rtv.php` viser skabelonen med fælles prikker for dem, der er logget ind, og grøn kommer af sig selv fra `video`-feltet i søgeindekset (Mediekorts `videoId`). Arbejdslisten (med knappen «Lav mediekort») linkes kun fra dashboardet, aldrig fra portalen. Knappen bruger `mediekort-bygger.html?yt=…&titel=…`, så den adresse skal Mediekort blive ved med at forstå.

- `album-lomme-bygger.html` (Album · Lommeudgave) har sin egen, enkle brugerflade, men laver albummet med en kopi af kernen fra `album-bygger.html` (stilarket og scriptet til den færdige fil, `buildAlbumHTML` og de funktioner, den bruger). Kernen kopieres af `tools/lav-album-lomme.py` mellem mærkerne `KERNE FRA ALBUM · BYGGER`, og den frie udgave laves af `fri/lav-fri-udgave.py`, som kalder opskriften til sidst. Ændres Album · Bygger, køres `python3 tools/lav-album-lomme.py` (og den frie opskrift), så albummerne bliver ens. Ret aldrig i kernen i hånden.

- `tools/feltoptager.html` laver lydfortællinger i **Lydfortælling · Byggerens filformat** og skriver selv `builderVersion`. Tælles `BUILDER_VERSION` op i `lydfortaelling-bygger.html`, skal `builderVersion` i Feltoptageren rettes med, ellers afviser byggeren filerne.

- `tools/fotolab.html` har en kopi af QR-beregningen fra `tools/qr-kode.html` (blokken `var QR = (function(){…})();`), så Fotolab kan lave QR-koder uden internet. Rettes beregningen i det ene værktøj, kopieres den uændret til det andet, og begge afprøves.

- Tegneværktøjet «Tegn på billedet» (pile, numre, rammer, tekst, slør og beskæring) findes i `vejledning-bygger.html`, `praesentation-bygger.html` og `tools/fotolab.html` (de to sidste som «Tegn og slør»). Rettes det ét sted, rettes det også de andre steder. Den bevidste forskel er, at Præsentation og Fotolab slører med grovere firkanter, så også ansigter bliver uigenkendelige. I Fotolab hedder objektet `tg` i stedet for `tegn` (Fotolab har en funktion `tegn()`), værktøjet ligger i sin egen blok, og kun åbning, lukning og gem er tilpasset.

- «Klip i Lydlab» i `tools/feltoptager.html` åbner `lydlab.html?fra=feltoptager` i samme mappe, og de to sender beskeder til hinanden (`lydlab-klar`, `feltoptager-lyd`, `lydlab-klippet`). Feltoptageren har en kopi af Lydlabs klip med blød overgang (`byggKlip`, 8 ms). Rettes beskederne eller klippet i den ene, rettes den anden med, og begge afprøves. Feltoptager og Lydlab skal altid ligge i samme mappe (også i `fri/`).

- «Dæmp baggrundsstøj» findes i `tools/lydlab.html`, `tools/feltoptager.html` og `tools/lydlab-samling.html`. Alle tre har RNNoise-scriptet (`<script id="rnnoiseKilde">`) og funktionen `dæmpStøj` med konstanterne over den, kopieret uændret fra Lydlab. Rettes det i Lydlab, kopieres det til Feltoptageren og Samling, og alle tre afprøves.

- `tools/lydlab-samling.html` har en kopi af Lydlabs lydbehandling fra `tools/lydlab.html` (konstanterne, loudness-målingen, begrænseren, `klipTavshed`, `lægFade` og `tilInt16`) og den samme lamejs. Rettes behandlingen i Lydlab, kopieres den uændret til Samling, og begge afprøves.

- `sbtv/piwigo.php` (arbejdslisten over Piwigo-galleriet) åbner Piwigo Albumbygger og Galleriarkiv med `?album=NUMMER`, så de adresser skal værktøjerne blive ved med at forstå. Grøn prik kommer af sig selv fra feltet *Kilde* (`dc.source`), som Piwigo Albumbygger udfylder med albummets adresse (`…/index.php?/category/NUMMER`). Arbejdslisten linkes kun fra dashboardet og søgeportalens menu for dem, der er logget ind.

- `billedarkiv/billedarkiv.html` eksporterer albums med en `.json`-fil ved hvert billede, som **Album · Bygger** læser (kendes på `exportedFilename`). Ændres feltnavnene i eksporten, skal `album-bygger.html` og standardens afsnit 8.1 rettes med.

- `emneord.md` er foreningernes fælles emneord. Udgiveren siger, hvem der har lavet en historie, og de fælles emneord siger, hvad den handler om. Nye emneord skrives på listen, før de tages i brug. Listen står også i `tools/emneord.html`, som skal rettes med. Kør derefter `fri/lav-fri-udgave.py`, så forslagene i den frie udgave (`fri/emneord.html`) følger med.

- `skovapps/` er en personlig, slanket kopi af `sbtv/` til mit eget webhotel (uden foreninger, Piwigo og Roskilde TV, og den tager imod apps uden metadata). Rettelser i `sbtv/` kommer ikke med af sig selv. Rettes noget i `sbtv/`, som også gælder skovapps (fx sikkerhed, login eller søgningen), så spørg, om det skal kopieres med.

- `portal/` er projektets egen portal, som afløser WordPress-portalen. Den er en kopi af `sbtv/` uden foreninger, Roskilde TV og Piwigo, men med en forside, hvis tekst og udvalgte filer rettes på admin-siden, to ekstra sider som faner øverst (også `index.php`), og med sit eget udseende (byggernes farver og et mørkt bånd øverst). Rettelser i `sbtv/` kommer ikke med af sig selv. Rettes noget i `sbtv/`, som også gælder portalen (fx sikkerhed, login eller søgningen), så spørg, om det skal kopieres med. Alle adresser skal være relative, så mappen kan flyttes. Indholdet fra WordPress (Markdown og billeder) er råmateriale i en lokal mappe på min Mac og kommer **aldrig** i repoet. Indholdsmappen har sin egen `CLAUDE.md`, som laves ud fra `portal/CLAUDE-til-indholdsmappen.md`. Se `portal/LAES-MIG.md`.

- I søgeindekset (`sbtv/`) hører nøglen i `data/foreninger.json` (fx `rmu`) sammen med udgiveren i `PUBLISHERS`. Logoerne skal ligge i `sbtv/grafik/`, ikke i `data/`, som er spærret for besøgende.

## Sikkerhed

- Materialet til den afsluttende præsentation ligger i `afslutning-2027/`. Kun det, der må ses af alle, hører til der. Breve, pressemeddelelser før de er sendt ud, økonomi og personoplysninger hører til i det private repo `lokalhistorie-afslutning`. Se `afslutning-2027/LAES-MIG.md`.
- Repoet er **offentligt**. Læg aldrig adgangskoder, hashes, nøgler, logfiler eller driftsdata fra serveren i det (fx `sbtv/config.php` og `sbtv/data/`). Brug eksempelfiler uden rigtige værdier.
- Tag imod adresser fra brugere (fx `?hjem=`) med forsigtighed: kun relative adresser og `http(s)` er tilladt, aldrig `javascript:` eller `data:`.
- Adgangskoder til `sbtv/config.php` gemmes kun som bcrypt-hash. Hashen laves med `tools/password-hash.html` på min egen computer eller med `sbtv/lav-hash.php` på serveren.

## Ting jeg er særligt optaget af

- At resultatet kan bruges af mennesker, der ikke er vant til it.
- At de genererede filer er selvstændige og kan gemmes, deles og åbnes uden installation.
- At metadata (fx Dublin Core) bevares og håndteres efter standarden.

<!-- Tilføj løbende nye regler her, når du opdager noget, Claude bør huske. -->

