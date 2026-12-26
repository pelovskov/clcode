# Portalen · et lille CMS uden database

Her skal koden til projektets nye portal ligge. Portalen afløser WordPress-portalen, som har fortalt om «Lokalhistorie på tværs af generationer»: hvad vi har lavet, og hvordan man bruger det. Det gode indhold fra WordPress lever videre her, og resten bliver ryddet væk.

Portalen bliver bygget efter samme princip som den fælles søgeportal (`sbtv/`): almindelige PHP-filer på webhotellet, ingen database og ingen eksterne afhængigheder. Det kaldes et «flatfile CMS», fordi siderne ligger som almindelige filer.

## Koden og indholdet ligger to forskellige steder

| Hvad | Hvor | Kommer på GitHub? |
|---|---|---|
| **Koden** (PHP-filerne, der viser siderne) | her i `portal/` | ja, repoet er offentligt |
| **Indholdet** (siderne som Markdown og billederne) | en lokal mappe på Mac'en, fx `Dokumenter/portal-indhold` | **nej**, aldrig |
| **Adgangskoder** (`config.php`) | kun på webhotellet | **nej**, aldrig |

Sådan er reglerne også i `sbtv/`, hvor `data/` og `config.php` ikke kommer på GitHub. Grunden er den samme: repoet er offentligt, og indholdet fra WordPress kan indeholde ting, der ikke må være offentlige (fx kommentarer med navne og mailadresser), før det er ryddet op.

Indholdsmappen kan åbnes i Obsidian. Siderne er Markdown med egenskaber øverst (det, Obsidian kalder *properties*).

## Rydde op uden at slette

Giv hver side egenskaben `udgiv` øverst:

```
---
title: Sådan laver du et album
udgiv: ja
---
```

Portalen viser kun sider med `udgiv: ja`. Sider med `udgiv: nej` (eller uden egenskaben) bliver liggende i mappen, så intet går tabt, hvis man fortryder.

## Claude og indholdsmappen

Når der arbejdes i indholdsmappen med Claude Desktop, skal mappen have sin egen `CLAUDE.md`. Den ligger klar her som `CLAUDE-til-indholdsmappen.md`. Kopiér den til indholdsmappen og omdøb den til `CLAUDE.md`. Ret stien til clcode-mappen i bunden, hvis repoet ligger et andet sted på Mac'en.

## Status

December 2026: Mappen og reglerne er lavet. Næste skridt er en gennemgang af indholdet (hvor mange sider, hvordan de er bygget op, billeder, links og rester fra WordPress). Ud fra den laves en plan for selve CMS'et: forside, menu, sider, billeder og login.
