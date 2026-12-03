# Skovapps · Søgeportal

En personlig udgave af søgeportalen (`sbtv/`) til Poul Erik Løvskovs eget webhotel på skovapps. Her lægger du dine singlefile-apps op, så de hurtigt kan deles med et link. Søgesiden er offentlig, så alle kan se oversigten.

Forskellen fra foreningsudgaven:

- **Alle HTML-filer tages imod.** Filer fra Byggerne får titel, ophav, emneord og beskrivelse fra deres metadata, som altid. Andre apps (eksperimenter, små værktøjer, byggerne selv) får titlen fra `<title>`, beskrivelsen fra `<meta name="description">` og ophavet fra `<meta name="author">`. Har filen ingen titel, bruges filnavnet. Typen bliver *Software*, og de får et værktøjskasse-ikon på søgesiden.
- **Ingen foreninger.** Der er ingen forside med foreninger, ingen `foreninger.json` og ingen adresser som `?forening=sfb`. Søgesiden (`index.php`) er forsiden.
- **Ingen arbejdslister.** Ingen Piwigo-galleri (`piwigo.php`) og ingen Roskilde TV (`rtv.php`).
- **Feltet *Udgiver*** på søgesiden vises kun, når der er noget at vælge imellem, fx når nogle filer er fra Byggerne med en udgiver, og andre er apps uden.

Koden er en kopi af `sbtv/`. Rettelser i `sbtv/` kommer **ikke** med af sig selv. Skal en rettelse også gælde her, skal den laves begge steder.

## Gode råd til dine apps

Skriv en kort beskrivelse øverst i hver app, så den er lettere at finde på søgesiden:

```html
<title>Renteberegner</title>
<meta name="description" content="Regner renters rente og afdrag ud.">
<meta name="author" content="Poul Erik Løvskov">
```

Lægger du en app op igen med samme filnavn, bliver den gamle skiftet ud, og linket, du har delt, er det samme.

## Filerne

| Fil | Hvad den gør |
|---|---|
| `index.php` | Søgesiden. Den er offentlig. |
| `upload.php` | Læg filer op (kræver login). |
| `admin.php` | Slet filer, byg søgesiden forfra, ret overskrift, opret og luk redaktører, se hvem der har gjort hvad. |
| `projekter.php` | Læg sider op til mappen `projekter/` og hjemmesidens `site.json` i roden af webhotellet (til hjemmesiden skovapps.dk). De kommer **ikke** på søgesiden. Kun for superadmins. |
| `statistik.php` | Besøg, mest åbnede filer og søgeord. Kræver login. |
| `vis.php` | Mellemstation, som tæller et klik og straks åbner filen. Søgesiden linker hertil. |
| `tilfaeldig.php` | Åbner en tilfældig fil. `tilfaeldig.php?type=Software` vælger kun blandt apps. |
| `start-her.html` | Til roden af et USB-stik ved siden af mappen `filer`. Se «Offline-kopi». |
| `kode.php` | Skift din egen adgangskode (for redaktører). |
| `login.php`, `logout.php` | Log ind og ud. |
| `lav-hash.php` | Laver adgangskode-linjer til `config.php`. Gemmer intet. Det samme kan gøres uden server med `tools/password-hash.html`. |
| `config.php` | Brugere og indstillinger. Den eneste fil, du normalt retter i. Ligger **ikke** i repoet. |
| `faelles.php` | Fælles kode, herunder skabelonen til søgesiden. |
| `filer/` | Alle de filer, der er lagt op, plus en færdig `soegeside.html`. Laves af serveren. |
| `filer/thumbs/` | Små billeder til søgesiden. Laves af sig selv, når en fil har et billede. |
| `data/` | Indeks, log, papirkurv, brugere og statistik. Laves af serveren og er spærret for adgang udefra. |

## Sådan sætter du det op

1. Læg hele mappen `skovapps` op på webhotellet, fx som `/apps/`. Webhotellet skal have PHP.
2. Kopiér `config-eksempel.php` til `config.php` på webhotellet.
3. Lav en adgangskode-hash med `tools/password-hash.html` på din egen computer (eller med `https://dit-domæne/apps/lav-hash.php`), og kopiér linjen ind i `config.php` under `$BRUGERE`, fx `'poul' => '$2y$12$…',`.
4. Skriv dit brugernavn i `$ADMINS`, fx `$ADMINS = ['poul'];`.
5. Sæt `$TILLAD_HASH_SIDE = false;`.
6. Gå til `upload.php`, log ind, og læg dine apps op. Overskrift og undertekst kan rettes på admin-siden.

## Tjek at data-mappen er spærret

Åbn `https://dit-domæne/apps/data/indeks.json` i browseren. Du skal få **Forbidden** (403). Får du filens indhold at se, læser serveren ikke `.htaccess`, og så skal webhotellets support spærre mappen `data/`.

Får du **500 Internal Server Error** på filerne i `filer/`, tillader webhotellet ikke `.htaccess` der. Slet så `filer/.htaccess`.

## Hvordan det virker

- Kun `.html`- og `.htm`-filer tages imod.
- En fil med samme navn som en eksisterende erstatter den gamle, også hvis store og små bogstaver er forskellige.
- Slettede filer lægges i `data/papirkurv/` og kan hentes tilbage med FTP, indtil papirkurven tømmes på admin-siden.
- Lægger du filer op eller sletter du dem med FTP, så tryk **Byg søgesiden forfra** på admin-siden.
- Fem forkerte adgangskoder fra samme sted giver 15 minutters pause.
- Statistikken gemmer kun tal: ingen IP-adresser og ingen cookies.

## Projektsider til hjemmesiden

Hjemmesiden skovapps.dk viser projekter, hvis sider (fx lavet i Sidebyggeren) ligger i mappen `projekter/` i roden af webhotellet, ved siden af `apps/`.
Dem kan du lægge op på siden **Projekter** (`projekter.php`) med træk og slip, ligesom på upload-siden:

- Kun superadmins kan se og bruge siden, fordi filerne lægges uden for søgeportalens egen mappe.
- Siderne bliver **ikke** indekseret og kommer ikke på søgesiden eller i offline-kopien.
- En side med samme navn som en eksisterende erstatter den gamle, også hvis store og små bogstaver er forskellige. Linket er det samme.
- Kun `.html`- og `.htm`-filer, der ligner en HTML-side, tages imod. `index.html` kan ikke lægges op her.
- Slettede sider lægges i `data/papirkurv/` med `projekter_` i navnet og kan hentes tilbage med FTP.
- Siden viser alle sider i mappen, også dem, der er lagt op med FTP.

### site.json

Samme side har en boks til hjemmesidens indholdsfil `site.json`, som ligger i roden af webhotellet. Gem filen på hjemmesidens redigeringsside, og træk den ned i boksen (eller vælg den og tryk **Læg site.json op**).

- Filen kontrolleres først. Er den ikke gyldig JSON, bliver den gamle liggende, og du får at vide hvorfor.
- Den gamle `site.json` gemmes altid som sikkerhedskopi i `data/site-json/`. De 10 nyeste bliver gemt.
- Under **Sikkerhedskopier** kan du hente en tidligere udgave tilbage med ét klik.
- Ligger `site.json` et andet sted, så skriv stien i `config.php` som `$SITE_JSON`.

Mappen `projekter/` skal findes og må gerne have samme rettigheder som `filer/`. Ligger den et andet sted end ved siden af `apps/`,
så skriv stien i `config.php` (se `config-eksempel.php`).

Sider fra Byggerne med billeder og lyd indeni kan være store. Tjek grænsen under knappen: den sættes af webhotellet (`upload_max_filesize` og `post_max_size`).

## Offline-kopi

Mappen `filer/` indeholder altid en opdateret `soegeside.html`. Hent hele mappen med FTP, så har du alle dine apps samlet med en søgeside, der virker uden internet. Læg `start-her.html` ved siden af mappen `filer`, så åbner et dobbeltklik søgesiden.

## Én ting at vide om sikkerhed

De filer, der lægges op, er HTML med JavaScript og kører på samme domæne som upload- og admin-siden. Læg kun apps op, du selv har lavet eller stoler på, og giv kun login til folk, du stoler på.
