# Oversigt over byggere og værktøjer

Status: 18. oktober 2026 · Builder-standard version 2.31 (`builder-standard.md`)

Versionsnummeret står i byggerens eller værktøjets topbar (eller, hvor der ikke er en topbar, i en kommentar øverst i filen). **Filformat** er det tal, en bygger skriver i sine færdige filer som `builderVersion`. Det tælles op, når formatet ændres, og en bygger afviser filer med et lavere tal end sit eget.

## Byggere

Byggerne laver en færdig fil, som kan gemmes, deles og åbnes uden internet. De følger Builder-standarden.

| Navn | Fil | Version | Filformat | Laver | dc.type |
|---|---|---|---|---|---|
| Sidebygger | `side-bygger.html` | 1.11 | 1 | artikelside om gader, steder og mennesker. Lange tekster kan foldes sammen med `+++ Læs mere` | Text |
| Album · Bygger | `album-bygger.html` | 3.8 | 3 | billedalbum med grid og lightbox, hvor man kan stryge til siden på telefonen. Billederne kan blandes, hver gang albummet åbnes (med det første billede fast, hvis man vil). Kan låses med en kode, så billeder og tekster kun kan ses med koden, mens titel og Dublin Core stadig kan findes (standardens 5.9). Lange tekster kan foldes sammen med `+++ Læs mere` | Image |
| Album · Lommeudgave | `album-lomme-bygger.html` | 0.2 | 3 | prøveudgave: en helt enkel albumbygger til telefonen, bygget som Feltoptageren med ét trin pr. skærm og uden forhåndsvisning. Vælg billeder, skriv en tekst til hvert, giv albummet et navn, gem eller del. Laver et almindeligt album (samme format som Album · Bygger), som kan rettes videre i den store bygger. Kernen kopieres fra Album · Bygger af `tools/lav-album-lomme.py` | Image |
| Byvandring · Bygger | `byvandring-bygger.html` | 1.3 | 2 (eget format, `appData`) | byvandring med nummererede stop, gangrute, afstand og gåtid, eller et stedkort med alle steder og kategorifilter. Billeder, lyd og tekst ligger i filen, og kortprogrammet Leaflet også, så kun kortbillederne kræver net. Ophav ved hvert billede og hver lydfil, Dublin Core og standardens udgivere og temaer. Den færdige byvandring har «Gem filen», hjem-knap, «Om denne fil» og mørk tilstand, «Vejen hertil» ved hvert stop og «Gå turen hjemmefra», hvor stoppene vises ét ad gangen, fortællingerne spiller efter hinanden (ellers læser oplæseren teksten), og turen går videre af sig selv. Kan importere listen fra værktøjet til glemte butikker (`data.json`) som stedkort. Projekterne gemmes også i browseren. De bevidste afvigelser står i standardens afsnit 5.10. Bygget videre på en prøveudgave i `skal-undersoeges/` | InteractiveResource |
| Enkeltbillede · Bygger | `enkeltbillede-bygger.html` | 3.4 | 3 | ét billede i høj kvalitet med tekst og Exif | Image |
| Før og Nu · Bygger | `foer-og-nu-bygger.html` | 2.3 | 2 | to billeder fra samme sted, rettet ind oven på hinanden, med skyder eller overtoning | Image |
| Bogbygger | `bog-bygger.html` | 4.5 | 4 | e-bog med forside og kapitler. Lange tekster kan foldes sammen med `+++ Læs mere` | Text |
| Lydfortælling · Bygger | `lydfortaelling-bygger.html` | 4.4 | 4 | lydafspiller med billede og tekst. Lange tekster kan foldes sammen med `+++ Læs mere` | Sound |
| Mediekort · Bygger | `mediekort-bygger.html` | 2.5 | 1 | kort til en video, en podcast eller et talende billede. En videofil kan ligge i mappen ved siden af kortet (mappeformatet, standardens 5.7) med en reserve på nettet og et kontroltal (SHA-256), og hele mappen kan gemmes som én zip-fil. Et kort med YouTube-video viser en bjælke øverst, når der ikke er internet (også på wifi uden internet). Lange tekster kan foldes sammen med `+++ Læs mere` | MovingImage eller Sound |
| Præsentation · Bygger | `praesentation-bygger.html` | 1.6 | 1 | billedshow til foredrag og oplæg, med pile, fuld skærm og automatisk visning. Hvert billede kan have et link, som vises som en knap i forevisningen (eller åbnes med L). En rød pegeprik med en kort hale følger musen eller trackpadden (knappen «Pegeprik» eller tasten R), så man kan pege uden laserpointer og med ansigtet mod publikum | Image. «Tegn og slør» ved hvert billede: pile, numre, rammer, tekst, slør til ansigter og adresser, og beskæring |
| Henvisning · Bygger | `henvisning-bygger.html` | 2.3 | 2 | "skilt" der sender videre til en side på nettet | Text (kan ændres) |
| Samling · Bygger | `samling-bygger.html` | 2.3 | 2 | forside der binder 2–6 færdige filer sammen | Collection |
| Podcastserie · Bygger | `podcastserie-bygger.html` | 1.2 | 1 | én side med afspilningsliste til en serie på 2–6 lydafsnit, med lydfilerne i mappen ved siden af (mappeformatet), reserve på nettet og kontroltal. Afsnit kan hentes fra færdige mediekort | Sound |
| Piwigo Albumbygger | `piwigo-album-bygger.html` | 2.5 | 1 | billedalbum hentet fra et album i et Piwigo-galleri. Lange tekster kan foldes sammen med `+++ Læs mere` | Image. Forstår `?album=NUMMER`, så albummet udfyldes og hentes med det samme |
| Vejledningsbygger | `vejledning-bygger.html` | 2.4 | 1 | trin-for-trin vejledning, hvor hvert trin har et skærmbillede (sat ind med ⌘V, med pile, numre, rammer, tekst, sløring og beskæring tegnet direkte i byggeren), en video eller kun tekst og en forklaring | Text |

**Piwigo Albumbygger** skal ligge på galleriets egen webadresse for at kunne hente fra Piwigo. De andre kører lokalt.

## Værktøjer

Værktøjerne ligger i mappen `tools/`. De følger ikke Builder-standarden, men er hver især én fil, der virker uden internet.

| Navn | Fil | Version | Gør |
|---|---|---|---|
| Søgeside · Bygger | `tools/soegeside-bygger.html` | 1.4 | laver en søgeside ud af en mappe med færdige filer |
| Metadata-hjælper | `tools/metadata-hjaelper.html` | 1.3 | laver en AI-prompt til Dublin Core og kontrollerer svaret |
| Fælles emneord | `tools/emneord.html` | 1.2 | de fælles emneord fra `emneord.md` som en side med søgning og en kopiér-knap ved hvert ord |
| Feltoptager | `tools/feltoptager.html` | 2.3 | optager lyd, rydder op og gemmer som mp3 eller som lydfortælling (HTML). «Klip i Lydlab» åbner Lydlab, og klippet kommer tilbage til Feltoptageren. «Dæmp baggrundsstøj» på skærmen «Hør resultatet» med de samme fire valg som i Lydlab, og valget huskes |
| Lydlab | `tools/lydlab.html` | 4.1 | gør en lydoptagelse klar: mono, jævn lyd og fast lydstyrke, ud kommer en mp3. «Dæmp baggrundsstøj» (slået fra som standard) dæmper susen, blæsere og trafik med RNNoise 0.2, som ligger inde i filen, i styrkerne Let, Middel og Kraftig. «Klip og trim» klipper begyndelse og slutning væk eller et stykke ud midt i (en pause, en hoste), med lyt, fortryd og zoom til præcise klip |
| Lydlab · Samling | `tools/lydlab-samling.html` | 2 | lægger flere numre (fx sange fra et kassettebånd) sammen til én mp3. Hvert nummer gøres klar som i Lydlab og får samme lydstyrke, og der er kort pause, blød overgang eller ingen pause imellem. «Dæmp baggrundsstøj» som i Lydlab (kun til tale, ikke til musik). Gemmer også en nummerliste med tidspunkter |
| Fotolab | `tools/fotolab.html` | 7 | farve-effekter, billedformat og Polaroid med håndskrevet tekst. «Tegn og slør» sætter pile, numre, rammer og tekst på billedet, slører ansigter og adresser og beskærer, som i Præsentation · Bygger. «Et billede med tekst 16:9» laver 1920 × 1080 eller stående 1080 × 1920 med teksten i en kant, på en stribe eller uden billede, og en valgfri QR-kode, til fx Præsentation · Bygger. Formatet «Delingsbillede» laver en JPG på 1200 × 630 under 300 KB til forhåndsvisningen, når et link sendes i en besked |
| Lydudtrækker | `tools/lydudtraekker.html` | 1.1 | trækker lyden ud af en HTML-fil som mp3, når den oprindelige lydfil er væk |
| Roskilde TV · arbejdsliste | `tools/rtv-arbejdsliste.html` | – | alle Roskilde TV's udsendelser med knappen «Lav mediekort», der åbner Mediekort med videoen udfyldt. Laves af `tools/lav-rtv-arbejdsliste.py` ud fra `roskilde-tv-videoarkiv.html`. Udgaven med fælles prikker ligger i søgeindekset som `sbtv/rtv.php` |
| Galleriarkiv | `tools/galleriarkiv.html` | 1.2 | gemmer et helt album fra Piwigo med alle underalbum som en almindelig mappe med albumsider, billeder i ca. 1650 px, miniaturer, `album.json` og `LAES-MIG.txt`, så galleriet kan ses uden PHP og database (standardens 5.8). Skal ligge på galleriets webadresse ligesom Piwigo Albumbygger. Forstår `?album=NUMMER`, så albummet udfyldes og findes med det samme |
| Må det komme med? | `tools/maa-det-komme-med.html` | 1.1 | tjek-lys om billeder, lyd og tekst med mennesker i, i tre udgaver (5. klasse, unge og studerende, og 60+, med tavshedspligt i praktik), med øvelser og samtykkesedler til udskrift. Vejledning, ikke juridisk rådgivning |
| Billedudtrækker | `tools/billedudtraekker.html` | 1.0 | trækker billederne ud af en HTML-fil, fx et gammelt album, som billedfiler eller samlet i en zip-fil |
| Musikpakke · Bygger | `tools/musikpakke-bygger.html` | 1 | laver en offline musik-app (PWA) med 3–5 samlinger som zip-fil |
| Skyggeramme | `tools/skyggeramme.html` | – | sætter en blød skygge om et skærmbillede til wikien |
| QR-kode | `tools/qr-kode.html` | 1.0 | laver en QR-kode til skilte og ark, med titel over og tekst under, og en forstavelse, der huskes. Koden regnes ud i browseren, så adressen sendes ingen steder hen. Gemmer koden som PNG og SVG, skiltet som PNG, og printer skiltet på A4 |
| Filnavne til webhotellet | `tools/filnavne-webhotellet.html` | 1.0 | slip en fil eller skriv et navn, og få et filnavn, der må komme på webhotellet (små bogstaver, tal og bindestreg, ét punktum). Lovlige navne, også dem fra byggerne (standardens 5.6), godkendes uændret. Advarer om filtyper, der ikke kan vises i en browser, og om store filer, og har en tjekliste før upload. Har sit eget udseende (en nummerplade) |
| Kodeord og hash | `tools/password-hash.html` | 2.0 | laver et sikkert kodeord og den linje med bcrypt-hash, der skal i `config.php` |

**Billedarkiv** ligger i sin egen mappe, fordi det er et helt system med sin egen datafil og vejledning:

| Navn | Fil | Version | Gør |
|---|---|---|---|
| Billedarkiv | `billedarkiv/billedarkiv.html` | 1.1 | ordner billeder i albums med titel, beskrivelse, fotograf, årstal og rækkefølge, og eksporterer et album som zip-fil til Album · Bygger. Kræver Chrome eller Edge. Se `billedarkiv/README.md` |

`–` betyder, at der ikke står noget versionsnummer i filen. Adgangskode-hashes til `sbtv/config.php` laver du med **Kodeord og hash** (`tools/password-hash.html`) på din egen computer eller med `sbtv/lav-hash.php` på serveren. De giver den samme slags hash.

Byggere og værktøjer er hver én fil og henter ikke kode eller skrifttyper fra fremmede steder. De kan bruges uden internet. Undtagelserne er det, de selv skal hente eller vise: Piwigo Albumbygger henter fra galleriet, og Mediekort viser YouTube-videoer.

## Fri udgave

I mappen `fri/` ligger **Lokalhistorier · fri udgave** til enkeltpersoner, skoleklasser og institutioner, som ikke er med i den fælles portal. Den har sin egen forside, `fri/index.html`, og sin egen vejledning, `fri/LAES-MIG.md`.

- **Byggere:** Side, Album, Enkeltbillede, Før og Nu, Bog, Lydfortælling, Mediekort, Præsentation, Samling og Vejledning i fri udgave. Udgiveren skrives i et tekstfelt, og der er kun temaerne Vinter, Sommer og Hindbær.
- **Værktøjer:** Søgeside · Bygger med neutrale ord, eget design og temaerne Vinter, Sommer og Hindbær, Forslag til emneord (de fælles emneord som frie forslag, uden Roskilde Festival), og Feltoptager, Lydlab, Lydlab · Samling, Fotolab, Skyggeramme, Må det komme med?, QR-kode og Filnavne til webhotellet uændret.
- **Lav dit første album:** `fri/kom-i-gang-album.html` er en startside til begyndere med billeder af hvert trin og kun fire værktøjer: Album først, og bagefter Enkeltbillede, Før og Nu og Fotolab. Den kan hentes for sig som startpakken `fri/kom-i-gang-album.zip`, hvor startsiden hedder `index.html`.
- **Lav dit første talende billede:** `fri/kom-i-gang-lyd.html` er startside nr. 2 til begyndere, i fire trin med skærmbilleder: find et billede og en fortæller, optag med Feltoptageren (og klip i Lydlab), lav et mediekort med Talende billede i Mediekort, og gem det. Den virker på både telefon og computer og nævner Lydfil / podcast til lange interview. Den kan hentes for sig som startpakken `fri/kom-i-gang-lyd.zip` med Feltoptager, Lydlab, Mediekort, Lydfortælling, Må det komme med? og huskesedlen til Mediekort.
- **Zip-fil:** Det hele kan hentes som `fri/lokalhistorier-fri-udgave.zip` med knappen på forsiden, når mappen ligger på en hjemmeside. Søgeside · Bygger og de søgesider, den laver, har desuden en knap, der gemmer søgesiden og dens filer som én zip-fil.
- **Opskriften:** Filerne laves af `fri/lav-fri-udgave.py` ud fra de almindelige byggere og har samme versionsnumre og filformater som dem.

## Andet

| Navn | Fil | Hvad det er |
|---|---|---|
| Dashboard | `bygger-dash.html` | forside med links til byggere og værktøjer |
| Roskilde TV · videoarkiv | `roskilde-tv-videoarkiv.html` | den offentlige liste over Roskilde TV's 3.048 udsendelser, uden knapper. Kan linkes fra portalen |
| Søgeindeks · Online | `sbtv/` | den samme søgeside som Søgeside · Bygger, men med login, upload, administration og en enkel statistik over besøg, klik og søgeord på et webhotel med PHP. `tilfaeldig.php?forening=sfb` åbner en tilfældig historie, fx fra en knap i WordPress. `piwigo.php` er en arbejdsliste over Piwigo-galleriet med fælles prikker og knapper til Piwigo Albumbygger og Galleriarkiv. Forsiden viser foreningernes fliser i en ny, tilfældig rækkefølge ved hvert besøg. Se `sbtv/LAES-MIG.md` |
| Portalen | `portal/` | projektets egen portal for «Lokalhistorie på tværs af generationer», som afløser WordPress-portalen. En kopi af Søgeindeks · Online uden foreninger, Roskilde TV og Piwigo, men med en forside, hvor teksten om projektet og de udvalgte filer rettes på admin-siden, to ekstra sider som faner øverst, der rettes på samme måde, og et link videre til den fælles søgeportal. Tager imod alle filer fra Byggerne, uanset udgiver. Byggernes farver og et mørkt bånd øverst, så den kan kendes fra søgeportalen. Alle adresser er relative, så mappen kan flyttes |
| Skovapps · Søgeportal | `skovapps/` | en personlig, slanket kopi af Søgeindeks · Online til Poul Erik Løvskovs eget webhotel på skovapps. Tager imod alle HTML-filer, også apps uden metadata (titel og beskrivelse tages fra `<title>` og `<meta name="description">`). Ingen foreninger, ingen Piwigo og ingen Roskilde TV. Siden «Projekter» lægger sider op til hjemmesidens mappe `projekter/` uden at indeksere dem og kan også lægge hjemmesidens `site.json` op (med kontrol og sikkerhedskopier). Rettelser i `sbtv/` følger ikke med af sig selv. Se `skovapps/LAES-MIG.md` |
| SFB-afspiller | `afspiller/` | afspiller historier direkte fra zip-filer (mappeformatet), uden udpakning. Kan lægges på hjemmeskærmen som en app (PWA) og virker uden internet. Historiehylden på webhotellet henter historier ind i appen med ét tryk. Version 0.13, prøveudgave. Adminsiden i `afspiller/admin/` (login, upload i stykker, flyt og slet) passer hylden uden FTP. Kan også vise et galleriarkiv. Mappen er selvstændig og kan blive sit eget projekt. Se `afspiller/LAES-MIG.md` |
| Pengeskab | `pengeskab/` | krypteret notefil til private: logins, adgangskoder, webadresser, kontonumre og noter, låst med brugernavn og adgangskode (AES-256). `pengeskab.html` er værktøjet (version 1.4, med faner, fx én pr. person, og en knap, der henter noter fra et andet pengeskab, også et fra en ældre udgave), og `index.html` er arket til private med QR-kode og knappen «Hent Pengeskab». Gem ny udgave henter en ny, krypteret kopi af filen. Har intet med lokalhistorie at gøre og ligger derfor i sin egen mappe. Følger ikke Builder-standarden og har bevidst ingen metadata |
| Formidling | `formidling/` | præsentationsmateriale, der kan ses på skærmen og printes som ét A4-ark. `fri-til-alle.html` er et ark til enkeltpersoner, familier og små foreninger om den frie udgave («Har du en historie i skuffen?»), `fri-til-skoler.html` er et ark til skoler, `fri-udgave.html` er den grundige side til alle med trin, idéer, afsnittet «I skolen» og spørgsmål og svar, `forening.html` og `forening-ark.html` er den grundige side og arket til foreninger, med pladser til tre videoer `overblik.html` fortæller om hele projektet og idéen bag, og `projekt-dashboard.html` er en farverig oversigt med grafik, tidslinje og planer, som også kan vises som præsentation med piletasterne (afløser de ældre sider start.html og index.html fra Syd for Banen) |
| Builder-standarden | `builder-standard.md` | fælles regler for byggerne, version 2.31 |
| Projektresumé | `projekt-resume.md` | kort fortælling om hele projektet til idéudvikling og sparring med mennesker og Claude |
| Fælles emneord | `emneord.md` | emneord, som alle foreninger staver ens, fx Musik og Arkitektur, så man kan finde et emne på tværs af foreningerne |
| Husregler | `CLAUDE.md` | regler for samarbejdet med Claude |

## Det hænger sammen

- **Feltoptager ↔ Lydlab.** «Klip i Lydlab» åbner `lydlab.html?fra=feltoptager` i samme mappe. De to taler sammen med beskederne `lydlab-klar`, `feltoptager-lyd` og `lydlab-klippet`. Kun listen over de stykker, der skal med, sendes tilbage, og Feltoptageren klipper selv med den samme bløde overgang (8 ms). Ændres beskederne eller overgangen i den ene, rettes den anden med.
- **Feltoptager → Lydfortælling · Bygger.** Feltoptageren gemmer lydfortællinger i Lydfortælling · Byggerens filformat (nu 4). Tælles filformatet op i byggeren, skal Feltoptageren rettes med, ellers kan byggeren ikke indlæse filerne.
- **Byggerne → Søgeside · Bygger og Søgeindeks · Online.** Søgesiderne læser Dublin Core-oplysningerne i de færdige filer.
- **Samling · Bygger** samler færdige filer fra de andre byggere.
- **Billedarkiv, Google Takeout og Fotosafari → Album · Bygger.** Album · Bygger læser deres sidecar-filer, når man vælger billederne og sidecar-filerne på én gang (standardens afsnit 8.1). Billedarkiv ligger i `billedarkiv/`. Fotosafari er dit eget værktøj og ligger ikke i repoet.

## Nævnt i standarden, men ikke i repoet endnu

PWA · Bygger. Standarden beskriver den, men filen ligger ikke her.

## Filnavne

Byggere hedder `navn-bygger.html`. Værktøjer hedder det enkleste, der passer (`fotolab.html`), også uden versionsnummer i navnet, for adressen skal være den samme fra version til version. Små bogstaver, bindestreg mellem ordene og ingen æ, ø og å.
