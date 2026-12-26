# Portalen · Lokalhistorie på tværs af generationer

Projektets egen portal. Den afløser WordPress-portalen og fortæller om projektet «Lokalhistorie på tværs af generationer»: hvad vi har lavet, og hvordan man bruger det. Indholdet er filer lavet med Byggerne, fx sider fra Sidebyggeren, mediekort, vejledninger, albums og lydfortællinger. Portalen viser dem med søgning og filtre, ligesom den fælles søgeportal.

Portalen er en kopi af Søgeindeks · Online (`sbtv/`), uden foreninger, Roskilde TV og Piwigo-galleri. Til gengæld har den en **forside**, hvor teksten om projektet rettes direkte på admin-siden, og hvor du selv vælger, hvilke filer der skal vises, og **to ekstra sider**, som vises som faner øverst. Den har sit eget udseende med byggernes farver (varmt papir, rustrød og mosgrøn) og et mørkt bånd øverst, så man kan se, at man er på projektets portal og ikke i søgeportalen.

Rettelser i `sbtv/` kommer **ikke** med af sig selv. Skal en rettelse også gælde her (fx sikkerhed, login eller søgningen), skal den laves begge steder.

## Filerne

| Fil | Hvad den gør |
|---|---|
| `index.php` | Forsiden: teksten om projektet, en søgeboks, udvalgte filer og et link videre til den fælles søgeportal. Viser også de to ekstra sider (`index.php?side=2` og `index.php?side=3`). Offentlig. |
| `soeg.php` | Søgesiden med søgning og filtre på udgiver og type. Offentlig. |
| `upload.php` | Læg filer op (kræver login). Kun filer med Byggernes metadata tages imod, uanset udgiver. |
| `admin.php` | Ret forsiden og de to ekstra sider, vælg filer til forsiden, slet filer, byg søgesiden forfra, ret portalens navn og se hvem der har gjort hvad. |
| `statistik.php` | Besøg, mest åbnede filer og søgeord. Kræver login. |
| `vis.php` | Mellemstation, som tæller et klik og straks åbner filen. |
| `tilfaeldig.php` | Åbner en tilfældig fil. `tilfaeldig.php?type=Sound` vælger kun blandt lydfiler. |
| `start-her.html` | Til roden af et USB-stik ved siden af mappen `filer`. Se «Offline-kopi». |
| `kode.php` | Skift din adgangskode. |
| `login.php`, `logout.php` | Log ind og ud. |
| `lav-hash.php` | Laver adgangskode-linjer til `config.php`. Gemmer intet. Det samme kan gøres uden server med `tools/password-hash.html`. |
| `config-eksempel.php` | Skabelon til `config.php` med brugere og indstillinger. |
| `faelles.php` | Fælles kode, herunder skabelonen til søgesiden. |
| `filer/` | Alle de filer, der er lagt op, plus en færdig `soegeside.html`, som virker uden internet. Laves af sig selv. |
| `data/` | Indeks, log, papirkurv, forsidens tekst og de ekstra siders tekst (`forside.json`) og statistik. Laves af sig selv og er spærret for besøgende. |

`config.php`, `data/` og `filer/` kommer **aldrig** i repoet, fordi det er offentligt. De ligger kun på webhotellet.

## Sådan sætter du den op

1. Læg hele mappen `portal/` op på webhotellet, fx som `/over/projekt/`. Mappen må gerne hedde noget andet.
2. Kopiér `config-eksempel.php` til `config.php` på webhotellet.
3. Lav en hash af din adgangskode med `tools/password-hash.html` på din egen computer (eller med `lav-hash.php` på webhotellet), og sæt linjen ind under `$BRUGERE` i `config.php`, fx `'poul' => '$2y$12$…',`. Skriv også dit brugernavn i `$ADMINS`, fx `['poul']`.
4. Sæt `$TILLAD_HASH_SIDE = false;`, når du er oprettet.
5. Åbn `…/projekt/login.php`, log ind, og læg de første filer op.
6. Gå til **Admin → Forsiden**, skriv teksten om projektet og indsæt linket til den fælles søgeportal, fx `https://sfbbilleder.eu/over/sbtv/forside.php`.

## Forsiden

Forsidens tekst skrives i et stort tekstfelt på admin-siden. Lidt formatering er mulig:

- En tom linje laver et nyt afsnit.
- `## Overskrift` på sin egen linje laver en mellemoverskrift.
- Linjer, der begynder med `- `, bliver en punktopstilling.
- `**sådan**` giver fed skrift.
- `[Læs mere](https://…)` laver et link. Kun almindelige webadresser og adresser på samme websted er tilladt.

Filer vælges til forsiden med knappen **På forsiden** ved hver fil i admin-sidens filliste. Er der ikke valgt nogen, viser forsiden de seks nyeste filer.

## De to ekstra sider (fanerne øverst)

Bliver forsidens tekst for lang, kan noget af den flyttes over på to ekstra sider. De ser ud som forsiden, med søgeformular og fod, men har deres egen tekst og viser ikke udvalgte filer.

1. Gå til **Admin → Side 2** (eller **Side 3**).
2. Skriv fanens navn (kort, fx «Om projektet»), en overskrift og teksten. Formateringen er den samme som på forsiden.
3. Tryk **Gem side 2**.

Fanen kommer først frem for besøgende, når siden har både et navn og en tekst. Indtil da kan du se siden som kladde med linket **Se side 2**, når du er logget ind. Vil du skjule en side igen, så slet fanens navn og gem. Teksten bliver liggende.

Vil du linke til en af siderne fra en tekst, så skriv `[Læs mere](index.php?side=2)`.

## Når portalen skal opdateres

Læg de rettede `.php`-filer op oven i de gamle. Lad `config.php` og mapperne `data/` og `filer/` på webhotellet være, for der ligger din adgangskode, dine tekster og dine filer.

## Flytte portalen

Alle adresser i portalen er relative, så hele mappen kan flyttes til en ny adresse eller et andet webhotel og stadig virke:

1. Hent hele mappen med FTP, **også** `config.php`, `data/` og `filer/`.
2. Læg den op på den nye adresse.
3. Ret linket på den gamle adresse, hvis andre linker dertil.

Efter flytningen skal du logge ind igen. Forsidens og de ekstra siders tekst, filerne, de udvalgte filer og statistikken følger med, fordi de ligger i `data/` og `filer/`.

## Offline-kopi

Mappen `filer/` indeholder altid en færdig `soegeside.html`. Kopierer du hele mappen, også `filer/thumbs/` med de små billeder, til et USB-stik sammen med `start-her.html`, har du portalens filer i en udgave, der virker uden internet. Forsiden kommer ikke med, kun søgesiden.

## Indholdet fra WordPress

Indholdet fra den gamle WordPress-portal ligger som Markdown og billeder i en lokal mappe på Mac'en, hvor det kan åbnes i Obsidian. Det er råmateriale: Det vigtigste laves om til filer med Byggerne (fx Sidebyggeren og Mediekort · Bygger) og lægges op her. Selve WordPress-indholdet kommer ikke på GitHub. Skal Claude hjælpe i den lokale mappe, så læg `CLAUDE-til-indholdsmappen.md` derind og omdøb den til `CLAUDE.md`.
