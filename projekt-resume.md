# Projektresumé: Lokalhistorier, værktøjskassen

Status: oktober 2026

Resuméet er skrevet til idéudvikling og sparring med mennesker og med Claude. Det fortæller, hvad projektet er, hvem det er til, hvad der findes nu, og hvilke spørgsmål der er åbne. Reglerne for, *hvordan* Claude arbejder i repoet, står i `CLAUDE.md`. De tekniske detaljer står i `builder-standard.md` og `oversigt.md`.

**Sådan bruges resuméet:** Del filen med dem, du vil sparre med. Med Claude kan du vedhæfte den eller sætte teksten ind i starten af en samtale og så skrive, hvad du vil tale om.

## Idéen i én sætning

Frivillige i foreninger og grupper med historier fra Roskilde og omegn skal kunne lave flotte, holdbare formidlingsfiler (artikler, fotoalbums, lydfortællinger, e-bøger og præsentationer) uden at kunne programmere, og filerne skal kunne findes på tværs af foreningerne.

## Baggrund

**Inspirationen** kom fra oplæg og foredrag. De fleste, der har stået foran et publikum, kender det: Ingen havde tænkt på, at der skulle være internet, eller PowerPoint-præsentationen ville ikke køre på en forældet computer. Derfor er værktøjerne lavet, så albums, lydfortællinger og præsentationer kører direkte fra et USB-stik, helt uden netforbindelse og uden at installere noget. Det har imponeret mange tilhørere og er grunden til, at hele systemet bygger på singlefile og offline.

Det handler også om fremtiden. Så længe der er gode og stabile netforbindelser, bruger vi dem selvfølgelig, men intet må *afhænge* af dem. En fil, der virker i dag uden net og uden installation, har gode chancer for også at virke om mange år.

Projektet startede som "Lokalhistorie på tværs af generationer" i Syd for Banen. Det lykkedes ikke så godt, så projektet er åbnet for andre aktører. Derfor handler det nu om **lokalhistorier** og ikke kun om lokalhistorie. Som Syd for Banen siger: Lokalhistorie er ikke kun vikinger, men det, der foregår lige uden for døren. Med den drejning passer Røde Kors og Roskilde Musik lige så godt ind som de historiske foreninger.

## Hvem er det til?

- **Brugerne** er frivillige, mange af dem ældre og ikke vant til it. Alt skal være enkelt, tydeligt og let at læse.
- **Foreningerne og fællesskaberne** er i dag:
  - Syd for Banen - Lokalhistorisk Forening;
  - Historisk Samfund for Roskilde Amt;
  - Roskilde TV;
  - Røde Kors;
  - Roskilde Musik;
  - cirkler, et fællesskab for dem, der gerne vil lære nye mennesker at kende;
  - Egnshistorisk Forening i Gundsø (Jyllinge-egnen, det gamle Gundsø Kommune), den nyeste, med fra december 2026.
  - Desuden kan man vælge *Privat* som udgiver.
- **Publikum** er alle med interesse for Roskildes historie.

## Sådan hænger det sammen

1. **En bygger** er en side, man åbner i browseren. Man udfylder felter, lægger billeder eller lyd ind og vælger farvetema efter forening. Ud kommer én færdig fil.
2. **Den færdige fil** kan gemmes, deles på en hjemmeside, sendes på mail og åbnes om mange år, også uden internet. Byggeren kan åbne filen igen, så den kan rettes.
3. **Metadata** (Dublin Core) ligger inde i hver fil: titel, ophav, emneord, udgiver, dato og meget mere. Det svarer til et kartotekskort i et arkiv. Oven i det står billedteksten synligt ved billedet, og alt-teksten beskriver billedet for dem, der ikke kan se det. Alle tre lag ligger i samme fil, så billede og fortælling ikke kan skilles ad, som i et gammeldags fotoalbum, hvor teksten stod under billedet og ikke på bagsiden.
4. **Søgesiderne** læser metadataene og gør filerne søgbare:
   - Søgeside · Bygger laver en søgeside til en mappe med filer;
   - Søgeindeks · Online er en fælles søgeportal på webhotellet, hvor hver forening kan få sin egen visning. En enkel statistik viser, hvor mange der kommer forbi, hvilke historier de åbner, og hvad de søger efter. Den gemmer kun tal, intet om hvem.
   - Skovapps · Søgeportal (`skovapps/`, november 2026) er en personlig, slanket kopi til Poul Erik Løvskovs eget webhotel på skovapps, hvor private ting og eksperimenter holdes adskilt fra foreningernes. Den tager imod alle singlefile-apps, også dem uden metadata, så de hurtigt kan deles med et link.
5. **Fælles emneord** (fx Musik og Arkitektur) gør det muligt at finde alt om et emne på tværs af foreningerne. Udgiveren siger, *hvem* der har lavet historien, og emneordet siger, *hvad* den handler om.

## Hvad findes nu?

**12 byggere:**

| Bygger | Laver |
|---|---|
| Sidebygger | artikelsider om gader, steder og mennesker |
| Album | billedalbum, hvor billederne kan ses i stort format |
| Enkeltbillede | ét billede i høj kvalitet med tekst |
| Før og Nu | to billeder fra samme sted med skyder |
| Bogbygger | e-bog med kapitler |
| Lydfortælling | lydafspiller med billede og tekst |
| Mediekort | kort til video, podcast eller et talende billede |
| Podcastserie | én side med afspilningsliste til en serie på 2–6 lydafsnit |
| Præsentation | billedshow til foredrag |
| Henvisning | "skilt", der sender videre til en side på nettet |
| Samling | forside, der binder flere filer sammen |
| Piwigo Album | album hentet fra foreningens billedgalleri |

**Værktøjer:** Feltoptager (optag lyd i marken), Lydlab og Fotolab (gør lyd og billeder klar; Lydlab kan også klippe og trimme en optagelse; Lydlab · Samling lægger flere numre sammen til én mp3 med samme lydstyrke; Fotolab laver også Polaroid med håndskrift og billeder med tekst og QR-kode i 16:9 til præsentationer og opslag), Metadata-hjælper (lader en AI foreslå metadata og kontrollerer svaret), Musikpakke, Skyggeramme, Billedarkiv (ordner billeder i albums), Galleriarkiv (gemmer et helt Piwigo-album som en mappe), «Må det komme med?» (tjek af samtykke til billeder, lyd og tekst med mennesker i, til skoleklasser, unge og studerende og 60+), et værktøj til sikre adgangskoder QR-kode (QR-koder til skilte og ark, regnet ud på egen computer) og Filnavne til webhotellet (lovlige filnavne og en tjekliste før upload). Pengeskab (en krypteret notefil til private med logins og kontonumre, med sit eget ark til udskrift) har intet med lokalhistorie at gøre og ligger i sin egen mappe `pengeskab/`.

**Fælles regler:** Builder-standarden (version 2.30) sørger for, at alle byggere ser ens ud, har de samme syv farvetemaer og de samme udgivere og håndterer metadata ens.

## Fri udgave til alle andre

Den fælles portal er for foreningerne. Enkeltpersoner, skoleklasser, ungdomsskolen og andre institutioner skal også kunne lave historier, album og lydfortællinger, men uden at det hele kommer ind i den fælles samling. Til dem er der **Lokalhistorier · fri udgave** i mappen `fri/`, med sin egen forside:

- de samme byggere, plus Samling og Søgeside, så en skoleklasse kan samle sine ting i en mappe med egen forside og søgeside;
- udgiveren skrives frit, fx "7.b, Roskilde Lille Skole";
- kun tre farvetemaer, Vinter, Sommer og Hindbær.

Den frie udgave laves automatisk ud fra foreningernes byggere, så forbedringer følger med. Der er huskesedler til de vigtigste byggere, som kan printes på én side, og manuskripter til korte screencasts i mappen `vejledninger/`.

Til begyndere er der startsiden **«Lav dit første album»** (`fri/kom-i-gang-album.html`, november 2026). Idéen kom fra workshops med seniorer, hvor flere blev overvældede af de mange muligheder. Siden viser kun det, der skal bruges, i tre trin med skærmbilleder: Album først og bagefter Enkeltbillede, Før og Nu og Fotolab. Den kan hentes for sig som en lille startpakke (`fri/kom-i-gang-album.zip`). Siden virkede så godt, at der kom en startside nr. 2: **«Lav dit første talende billede»** (`fri/kom-i-gang-lyd.html`, november 2026), hvor man optager en fortælling om et gammelt billede med Feltoptageren, klipper i Lydlab og laver et mediekort. Den har sin egen startpakke (`fri/kom-i-gang-lyd.zip`).

**Låste album (december 2026).** Efter ønske fra brugere kan et album i Album · Bygger låses med en kode, fx når billederne endnu skal tjekkes for rettigheder, eller albummet kun er til familien. Billeder og tekster krypteres som i Pengeskab, mens titel, sted og Dublin Core stadig kan ses og findes i søgeportalen. Det er «lidt privatliv», ikke stærk sikkerhed, og en glemt kode kan ikke genskabes (standardens 5.9). Virker det godt, kan låsen komme i flere byggere, fx Enkeltbillede.

## Det, projektet holder fast i

- **Én fil pr. værktøj og pr. resultat.** Intet skal installeres, og intet afhænger af fremmede tjenester.
- **Holdbarhed.** Filerne skal kunne åbnes om mange år, så de bruger almindelig HTML.
- **Tilgængelighed.** Stor skrift, høj kontrast og tydelige knapper (WCAG 2.2 AA).
- **Metadata følger altid med**, så arbejdet kan findes og bruges igen.
- **Sikkerhed.** Repoet er offentligt, så adgangskoder og serverdata holdes ude af det.

## Åbne spørgsmål og idéer

**Næste skridt, der allerede er nævnt:**

- **Ny portal i stedet for WordPress (december 2026).** WordPress-portalen, som har fortalt om projektet, lukker snart. I stedet har projektet fået sin egen portal i `portal/`: en kopi af søgeportalen uden foreninger, Roskilde TV og Piwigo, men med en forside, hvor teksten om projektet skrives på admin-siden, og hvor man selv vælger de filer, der skal vises. Indholdet er filer lavet med Byggerne (uanset udgiver), med søgning og filtre, og forsiden linker videre til den fælles søgeportal. Den har byggernes farver og et mørkt bånd øverst, så man kan se forskel på den og søgeportalen. Alle adresser er relative, så den kan flyttes senere. Kun Poul Erik lægger op. Indholdet fra WordPress er lavet om til Markdown og ligger med billederne i en lokal mappe på Mac'en som råmateriale, som det vigtigste laves om til sider med Sidebyggeren og de andre byggere ud fra. Næste skridt: lægge portalen på webhotellet (fx `/over/projekt/`) og begynde at overføre indholdet.
- **Emneordslisten:** aftales med de andre foreninger og bygges senere ind i Metadata-hjælper, så stavemåden altid bliver ens.
- **Mørk tilstand:** Orange og rød tekst på mørk baggrund er lidt svag i de farvede temaer. Det kan rettes for alle temaer på én gang.
- **Roskilde Musik i søgeportalen:** mangler hjemmeside og rettighedstekst, når foreningen har bestemt dem.
- **Byggere, der er beskrevet i standarden, men ikke lavet endnu:** PWA-bygger. Vejledningsbyggeren (`vejledning-bygger.html`) er kommet med i november 2026: trin-for-trin vejledninger med skærmbilleder med pile og tekst, sat ind med ⌘V.
- **Video og store lydfiler (mappeformatet):** Film fra medlemsmøder, ofte digitaliserede videobånd og DVD'er på 10 minutter til over en time, og hele podcastserier er for store til at ligge inde i én fil. Standarden (afsnit 5.7) siger derfor nu: Én historie er én fil, når det kan lade sig gøre, og én mappe, når det skal. HTML-filen er stadig forsiden med sedlen, og mediefilerne ligger ved siden af med en reserve online. Det vigtigste er visning til møder uden at være afhængig af wifi. Mediekort (fra version 1.7) og Podcastserie · Bygger følger reglerne, med reserve på nettet, kontroltal og zip-fil. Tilbage står, at søgeportalen kan tage imod en hel mappe, og at Podcastserie kommer med i den frie udgave.
- **Idé: «Har du zip-filen? Vælg den her».** Mangler videoen eller lyden, fordi kun HTML-filen er kopieret, kunne kortet eller serien have en knap, hvor man vælger zip-filen (eller trækker den ind), og så afspilles mediet direkte fra zip-filen uden udpakning. Det kan lade sig gøre, fordi vores zip-filer er lavet uden komprimering. Det redder især Windows-brugere, der dobbeltklikker ind i en zip-fil og åbner HTML-filen derinde, så kun den bliver pakket ud. Knappen kunne også tage imod selve den løse mediefil.
- **En lokalhistorisk afspiller, «SFB-afspilleren» (påbegyndt i mappen `afspiller/`, version 0.13, med en adminside, hvor to personer kan lægge historier op og passe hylden uden FTP: virker på computeren og som app på telefon og tablet, med en historiehylde på webhotellet, hvor historier hentes ind i appen med ét tryk. Appen er blevet godt modtaget i november 2026).** Én HTML-fil på USB-stikket eller den bærbare, som man peger hen på en eller flere zip-filer. Den læser sedlen i hver zip-fil og viser et lille bibliotek med titel, billede, varighed og beskrivelse og afspiller video, podcast og hele serier direkte fra zip-filerne, med udvalgte stykker og kapitler. Til medlemsmøder kunne man lægge et program for aftenen (fx først 10 minutter af en film, så en podcast, så en anden film), som afspilleren tager ét ad gangen i fuld skærm, mens den, der viser, trykker Næste. Kontroltallene kan tjekke, at filerne er hele, før mødet begynder. Byggestenene findes allerede. Af sikkerhedsgrunde skal zip-filerne vælges, hver gang afspilleren åbnes.
  - **Telefon og tablet først (det er visionen, vi holder fast i).** På en computer kan de fleste finde ud af en zip-fil, men på telefoner og tablets er det en plage. Afspilleren laves derfor som en PWA: Man åbner den én gang fra nettet og lægger den på hjemmeskærmen (Android: «Installér app», iPhone og iPad: Del → «Føj til hjemmeskærm»). Derefter virker den uden internet. Man trykker på ikonet, vælger en downloadet zip-fil med fx en film, en podcastserie eller et stort galleri, og så afspilles eller vises den direkte, uden udpakning. Den samme afspiller virker også på en computer.
  - **Det skal man være opmærksom på:** Vælger man en meget stor fil på iPhone, kopierer iOS den først til appens eget område, hvilket tager lidt tid og kræver ledig plads. Afspilleren kan gemme kopier i sit eget lager, men pladsen er begrænset, og især iPhone kan rydde det, hvis appen ikke bruges længe, så zip-filen i *Filer* er altid den rigtige kopi (3-2-1). På Android kan appen også melde sig som modtager under Del, men det er kun en ekstra mulighed. Prøves på mindst én Android og én iPhone, før der loves noget. «PWA · Bygger» står allerede som planlagt i standarden, og Musikpakke · Bygger er et forbillede.

- **Galleriarkiv: galleriet skal kunne leve videre (standardens afsnit 5.8).** Piwigo-galleriet har over 5.000 billeder i 293 album, og kun én person kan passe webhotellet. Idéen er et værktøj, der gemmer et helt album med underalbum, fx Roskilde Domkirke med 8 underalbum og 572 billeder, som en almindelig mappe med HTML-sider, billeder i 1600-2000 px og alle tekster. Mappen kan åbnes med et dobbeltklik og lægges på et hvilket som helst webhotel uden PHP og database. Den supplerer en rigtig sikkerhedskopi af Piwigo (FTP og database). Kun titler, beskrivelser og fotograf kommer med, og SFB-afspilleren skal gerne kunne vise et galleriarkiv. Værktøjet Galleriarkiv 1.0 (`tools/galleriarkiv.html`) er lavet, og Domkirken med alle underalbum er hentet uden problemer over en 5G-forbindelse. SFB-afspilleren (fra 0.9) kan vise et galleriarkiv som zip-fil. I november 2026 kom en arbejdsliste over galleriet i søgeportalen (`sbtv/piwigo.php`): alle offentlige album med fælles prikker og en fremskridtsbjælke, så foreningen kan se, hvor meget der er reddet ud som album eller galleriarkiv.

- **Delingsbilleder i beskeder (forhåndsvisning).** Det vigtigste virker allerede: Man kan sende adressen på en fil, og folk kan se indholdet. Billedet i beskeden er pynt. Det vises kun med RCS (Google Beskeder) eller iMessage, ikke med almindelig sms, og helst når linket står alene eller sidst i beskeden. Delingsbilledet (feltet «Webadresse til delingsbillede», standardens 5.2) bør ligge på jeres eget webhotel som JPG på 1200×630 og under 300 KB, ikke i pCloud. Fotolab (fra version 5) har formatet «Delingsbillede», der laver billedet i den rigtige størrelse. Tilbage står en idé: at byggerne også skriver `og:image:width`, `og:image:height`, `og:image:alt`, `og:site_name` og `og:locale`. Det skrives i standardens afsnit 5.2, før det kopieres til byggerne. Faste links til ikoner på webhotellet kommer ikke i filerne, fordi de skal virke uden internet. Test med opengraph.xyz.

- **Fælles webhotel og dynamiske QR-koder (venter på webhotellet).** Foreningerne vil oprette et fælles webhotel med god plads og backup, som de betaler til i fællesskab, med et kort og godt domænenavn. Når det er på plads, laves en enkel styring af QR-koder: korte, faste adresser som `domæne.dk/q/12`, som skiltene altid peger på, en lille adminside (som søgeportalen og SFB-afspilleren har), hvor man retter, hvor hver kode sender hen, når en historie flytter, og en optælling af antal scanninger uden oplysninger om folk. Det laves med PHP på webhotellet, uden tjenester i skyen. Værktøjet QR-kode (`tools/qr-kode.html`) kan så få et felt til kodens nummer. Gode råd til domænet: kort, uden æ, ø og å, og et navn, man vil beholde i mange år. Skriv ned, hvem der betaler, og hvor login ligger.
  - **Ønskeliste til QR-kode:** en klikbar QR-kode som HTML til mails, WordPress og byggerne (praktisk, når koden ses på en telefon), flere skilte på én gang (fx en hel rute) og en PWA-udgave.
- **Søgeportalen: redaktører sletter deres egne filer (idé, december 2026, ikke besluttet).** I dag kan kun superadmins slette filer. Portalen husker allerede, hvem der har lagt hver fil op (`data/uploads.json`), og slettede filer havner i papirkurven, så de kan hentes tilbage. Mulighederne:
  1. Redaktøren må slette sine egne filer fra en liste «Mine filer» på upload-siden. Filen lægges i papirkurven, det skrives i loggen, og serveren tjekker selv, at filen er redaktørens egen. Filer lagt op med FTP eller af andre kan kun superadmins slette.
  2. Som 1, men kun i fx 14 dage efter upload, så man kan rette fejl, mens arkivet forbliver stabilt.
  3. «Bed om sletning»: redaktøren beder om det, og en superadmin bekræfter med ét tryk på admin-siden.
  4. Redaktører knyttes til en forening og må slette alle foreningens filer.
  Anbefalingen er 1 og 2 kombineret. Godt at vide: Mange sletninger er rettelser, og en rettet fil med samme navn erstatter den gamle. Skovapps har samme opbygning, så det skal afklares, om den skal have det med.
- **Søgeportalen, «Vis flere» (venter, til der er ca. 500 poster).** Målt i oktober 2026: 1.000 poster går fint, ved 10.000 bliver søgesiden langsom på ældre computere, fordi den tegner alle træf på én gang. En knap «Vis flere», der viser 50 ad gangen, løser det. Indekset indeholder kun metadata. Det er pladsen på webhotellet, der sætter den egentlige grænse. Antallet af poster kan ses i statistikken i admin.
- **Bogbyggeren: billeder i kapitlerne og print (venter, til behovet kommer igen).** I dag har en e-bog kun forsidebilledet. Idéen kom fra en bog om 55 huse på en villavej: billeder med billedtekst i kapitlerne (fx `[billede 3]` i teksten), en knap «Print dette hus» ved hvert kapitel og «Print hele bogen», og et printvenligt layout. Indtil da kan et sådant projekt laves som PDF og findes i søgeportalen med en henvisning.
- **Arket «Til uddannelser».** Et tredje ark ved siden af arket til alle og arket til skoler, der taler om studerende og undervisere, fx sygeplejerske-, pædagog- og lærerstuderende, med underviserne som brugere af byggerne til digitale undervisningsmidler (og et LMS som Canvas, Moodle eller itslearning, der skal prøves af). *Må det komme med?* har allerede niveauet «Unge og studerende» med tavshedspligt i praktik (1.1). Når arket er lavet, får linket på forsiden af den frie udgave «og til uddannelser».
- **Nye fælles emneord fra Gundsø (december 2026).** Med Egnshistorisk Forening i Gundsø kom to nye fælles emneord på listen: «Fiskeri og søfart» og «Landbrug og landsbyliv». «Roskilde Fjord» blev ikke et emneord, for stednavne skrives som ekstra emneord efter de fælles. Måske senere: en aftalt stavemåde for steder (fx Roskilde Fjord, Jyllinge, Jyllinge Havn, Gundsø) og «fortidsminder, gravhøje og arkæologi» i beskrivelsen af «Museer og kulturarv».
- **Nyt fælles emneord «Trafik og transport» og en trafikkrønike (december 2026).** Flere artikler om trafik er på vej, så emneordet er kommet på listen. Den første er «Roskildes trafikhistoriske krønike (1847–2027)», en interaktiv side med tidslinje, trafikkort og diagrammer, som Gemini har sammenskrevet ud fra Poul Erik Løvskovs egne tekster. Den er ikke lavet i en bygger, men pakket ind efter standarden (`skal-undersoeges/roskildes-trafikhistoriske-kroenike.html`): diagramprogrammet ligger i filen, skrifterne er computerens egne, og den har Dublin Core, hjem-knap, «Gem filen» og «Om denne fil», så den virker uden internet og kan ligge i søgeportalen. Originalen fra Gemini ligger uændret ved siden af. Den har ikke mørk tilstand og knapper til skriftstørrelse.
- **«Dæmp baggrundsstøj» i lydværktøjerne (december 2026).** Optagelser på en bærbar får nogle gange baggrundsstøj med, fx snak eller en bil. En bekendt foreslog RNNoise, et frit program, der er trænet til at skelne tale fra støj (samme slags teknik som i Boya-mikrofonernes støjdæmpning). Lydlab 4 har det som en prøve, lagt ind i filen, så det virker uden internet: Fra (standard), Let, Middel og Kraftig, hvor Let og Middel blander lidt af den oprindelige lyd ind, så stemmen bevarer sin klang. Det virker godt på susen, blæsere og trafik, men ikke på andre, der snakker. Lydlab-filen er blevet ca. 2 MB større. Første afprøvning var forbavsende god: Middel er rigtig god, og Kraftig fjerner meget støj, men tager hårdt fat i stemmen. Derfor kom det også i Feltoptageren 2.2 på skærmen «Hør resultatet», hvor man kan skifte styrke og høre lyden igen, og valget huskes. Afprøvningen på en Pixel 9 viste, at Middel også fjerner berøringsstøj, når man holder telefonen. Derfor er det ikke længere en prøve (Lydlab 4.1, Feltoptager 2.3), og Lydlab · Samling 2 har det også, dog kun til tale, for musik kan blive dæmpet. Man vælger selv styrken alle steder, og det står på Fra, til man vælger noget andet.
- **Fotolab: «Til print (A4)» (haster ikke).** Billederne med tekst er lavet til skærme (1920 × 1080). Printet på A4 giver det ca. 120–130 punkter pr. tomme: fint på en opslagstavle og rigtig godt til A5, men ikke helt skarpt tæt på. Et valg med højere opløsning til A4-plakater kan komme, når behovet er der. Godt at vide: tekstskyderen gør teksten mindre eller større ved korte linjer, men ved en lang linje, som allerede fylder hele bredden, sker der ingenting. Det kan rettes, så «mindre» altid virker, hvis det bliver et ønske.
- **Det vendbare billede (en tanke, måske senere).** Et digitalt foto med en bagside, som man vender som et rigtigt fotografi, med håndskrift på fotopapir. Beskrivelse og prøve ligger i `forslag/` (`spec-vendbart-billede.md` og `vendbart-billede-proeve.html`). Album · Bygger dækker allerede behovet med titel og beskrivelse ved hvert billede. Tages det op, er forslaget en valgfri «bagside» i Enkeltbillede · Bygger og senere i Albums lysboks, så gamle filer virker som før.
- **Startside nr. 2 er lavet** som «Lav dit første talende billede» (Feltoptager, Lydlab og Mediekort). En tredje om en lille lydfortælling eller minipodcast med Lydfortælling · Bygger kan komme senere, når erfaringerne fra de to første er samlet.
- **Byvandring · Bygger (december 2026, trin 1-3 lavet).** Byvandringer er der stor interesse for i Roskilde, og guiderne peger på seniorer, der ikke kommer ud eller ikke går så godt. En prøveudgave lavet med Gemini (`skal-undersoeges/`) er bygget videre til `byvandring-bygger.html`: byvandring med nummererede stop, gangrute og gåtid, eller et stedkort. Trin 1: Leaflet ligger i filen (kun kortbilleder og adressesøgning kræver net), eksemplerne har tegnede eksempelbilleder i stedet for andres fotos, felter til ophav ved billede og lyd, Dublin Core, standardens udgivere og temaer. Næste trin:
  - Trin 2 er lavet: «Gem filen», hjem-knap, «Om denne fil» og mørk tilstand i den færdige byvandring, standardens afsnit 5.10 om de bevidste afvigelser og en fri udgave.
  - Trin 3 er lavet: «Gå turen hjemmefra» viser stoppene ét ad gangen med store billeder og et lille kort, afspiller fortællingerne efter hinanden (ellers læser oplæseren teksten op) og går videre af sig selv efter en nedtælling på 8 sekunder. Ved hvert stop kan der skrives «Vejen hertil», og byggeren peger på Feltoptageren til at optage fortællingerne.
  - Tjek vilkårene for kortbilleder (OpenStreetMap, Esri) og adressesøgning (Nominatim, Photon), før den bruges bredt.
  - Jeres egne billeder og lydfortællinger skal på, før byvandringen om Roskildes kilder kan udgives.
- **Album · Lommeudgave (prøveudgave, december 2026).** På to workshops med seniorer over 70 foretrak deltagerne at arbejde på telefonen, selv med den lille skærm. Feltoptagerens enkle brugerflade vakte stor glæde, og de var optaget af Album, Lydfortælling og Fotolabs Polaroid med håndskrift. Derfor er der en lommeudgave af Album (`album-lomme-bygger.html`), bygget som Feltoptageren: ét trin pr. skærm (vælg billeder, skriv om hvert billede, giv albummet et navn, gem eller del), store knapper og ingen forhåndsvisning. Den laver et helt almindeligt album i samme format som Album · Bygger, så den er en trappe op til den store bygger og ikke en blindgyde. Tanker til senere, når den er prøvet af:
  - Spørg deltagerne, hvor de gik i stå på telefonen i den store Album · Bygger, og hvad de savner i lommeudgaven.
  - Diktering med tastaturets mikrofon er nævnt som tip. Del-knappen sender albummet direkte til fx Messenger eller mail.
  - Måske senere: billederne vist som Polaroid med håndskrift (fra Fotolab), byt om på rækkefølgen, og en lommeudgave af Lydfortælling.
  - Lommeudgaven følger ikke standardens layout med forhåndsvisning og Dublin Core-felter. Dublin Core udfyldes af sig selv (titel, dato, type, sprog og evt. navn og beskrivelse). Bliver den en fast del af værktøjskassen, skal det skrives ind i standarden.
- **Søgeindekset på et USB-stik og en tablet (idéer, haster ikke).** Mappen `filer` fra webhotellet er et færdigt offline-arkiv, og med `sbtv/start-her.html` i roden af et USB-stik åbner søgesiden med ét dobbeltklik (november 2026, i alt ca. 679 MB). To idéer til senere:
  - **En lille informationsside i «start her»**, før søgesiden: hvad arkivet er, hvem der har lavet det, og en stor knap til søgesiden.
  - **Arkivet på iPad og Android-tablets.** Det virker ikke at kopiere mappen over, for tablets kan ikke åbne HTML-filer fra deres lager ordentligt. Idéen er, at SFB-afspilleren (som allerede er en app på hjemmeskærmen og kan vise et galleriarkiv) også kan åbne en **arkivpakke**: mappen `filer` pakket som zip, med søgesiden og historierne inde i. Pakken bør deles op, fx én pr. forening (som `?forening=sfb`), så den ikke bliver for stor. Med net kan søgeportalen bruges direkte på tabletten.

**Gode spørgsmål til sparring:**

- Hvordan får vi flere foreninger og frivillige til at bruge værktøjerne? Hvad skal en introduktion eller et kursus indeholde?
- Hvilke emner går igen på tværs af foreningerne, og hvilke emneord mangler på listen?
- Hvordan bliver søgeportalen et fælles sted, som foreningerne har lyst til at linke til?
- Hvilke typer historier kan vi ikke lave i dag? Er der brug for en ny bygger?
- Hvordan sikrer vi, at filerne bliver bevaret på lang sigt, fx med backup og aflevering til et arkiv?

## Filer, der er gode at kende

| Fil | Indhold |
|---|---|
| `projekt-resume.md` | dette resumé |
| `oversigt.md` | alle byggere og værktøjer med versioner |
| `builder-standard.md` | de fælles regler for byggerne |
| `formidling/` | præsentationsmateriale til foreninger, skoler og enkeltpersoner, til skærm og print |
| `afslutning-2027/` | materiale til den afsluttende præsentation i marts–april 2027 (kun det offentlige; breve, pressekladder og økonomi ligger i det private repo `lokalhistorie-afslutning`) |
| `emneord.md` | de fælles emneord. Findes også som siden `tools/emneord.html` med kopiér-knapper |
| `CLAUDE.md` | husregler for samarbejdet med Claude |
| `bygger-dash.html` | forside med links til det hele |
| `sbtv/LAES-MIG.md` | vejledning til søgeportalen på webhotellet |
| `skovapps/LAES-MIG.md` | vejledning til den personlige søgeportal på skovapps |
| `portal/LAES-MIG.md` | projektets egen portal, som afløser WordPress: forside med tekst om projektet, søgning og filtre i filer fra Byggerne |
