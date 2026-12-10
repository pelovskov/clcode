#!/usr/bin/env python3
"""Lav Album · Lommeudgave.

Lommeudgaven (album-lomme-bygger.html) har sin egen, meget enkle brugerflade,
men albumfilen laves med nøjagtig den samme kode som Album · Bygger. Den kode
(«kernen») kopieres her ind mellem mærkerne

    <!-- KERNE FRA ALBUM · BYGGER START -->
    <!-- KERNE FRA ALBUM · BYGGER SLUT -->

Kør opskriften, hver gang Album · Bygger ændres:

    python3 tools/lav-album-lomme.py

Den laver to filer:
  album-lomme-bygger.html       kernen fra album-bygger.html (foreningernes temaer)
  fri/album-lomme-bygger.html   kernen fra fri/album-bygger.html (Vinter, Sommer, Hindbær)
Den frie udgave af Album skal derfor være lavet først (fri/lav-fri-udgave.py kalder
selv denne opskrift til sidst).
"""
import re
import sys
from pathlib import Path

ROD = Path(__file__).resolve().parent.parent
START = '<!-- KERNE FRA ALBUM · BYGGER START -->'
SLUT = '<!-- KERNE FRA ALBUM · BYGGER SLUT -->'

# Konstanter og funktioner fra Album · Bygger, som buildAlbumHTML har brug for.
KONSTANTER = ['BUILDER_VERSION', 'FORMAT_NAME', 'PREVIEW_MAX', 'OUTPUT_CSS', 'OUTPUT_JS',
              'DC_FIELDS', 'DC_LABELS', 'THEMES']
FUNKTIONER = ['hexToRgba', 'escapeHtml', 'safeJson', 'stripMdToPlain', 'slugify', 'inlineMd',
              'mdToHtml', 'buildDcMetaTags', 'buildDcSection', 'buildPrivatHtml', 'buildAlbumHTML']


def blok(s, start_moenster, navn):
    """Fra en linje, der begynder med start_moenster, til den første linje, der begynder med } eller ];"""
    m = re.search(r'^' + start_moenster, s, re.M)
    if not m:
        sys.exit(f'Fandt ikke {navn} i Album · Bygger')
    slut = re.search(r'^(\}|\];|\};)[^\n]*\n', s[m.start():], re.M)
    if not slut:
        sys.exit(f'Fandt ikke slutningen på {navn}')
    return s[m.start():m.start() + slut.end()]


def kerne(album):
    dele = []
    for navn in ('outputCss', 'outputJs'):
        m = re.search(r'<script type="text/plain" id="' + navn + r'">.*?</script>\n', album, re.S)
        if not m:
            sys.exit(f'Fandt ikke {navn} i Album · Bygger')
        dele.append(m.group(0))
    js = []
    for k in KONSTANTER:
        m = re.search(r'^const ' + k + r' = [^\n]*\n', album, re.M)
        if not m:
            sys.exit(f'Fandt ikke konstanten {k}')
        # Tag linjer med, til klammerne er lukket, og linjen slutter med ;
        tekst, dybde = '', 0
        for linje in album[m.start():].split('\n'):
            tekst += linje + '\n'
            dybde += linje.count('{') + linje.count('[') - linje.count('}') - linje.count(']')
            if dybde <= 0 and re.sub(r'\s*//.*$', '', linje).rstrip().endswith(';'):
                break
        js.append(tekst)
    for f in FUNKTIONER:
        js.append(blok(album, r'function ' + f + r'\(', f))
    return (START + '\n<!-- Kopieret af tools/lav-album-lomme.py fra Album · Bygger. Ret den ikke i hånden. -->\n'
            + ''.join(dele) + '<script>\n' + '\n'.join(js) + '</script>\n' + SLUT)


def lav(skabelon, album_fil, ud_fil, fri=False):
    album = (ROD / album_fil).read_text(encoding='utf-8')
    s = skabelon
    a, b = s.index(START), s.index(SLUT) + len(SLUT)
    s = s[:a] + kerne(album) + s[b:]
    if fri:
        s = s.replace('<title>Album · Lommeudgave</title>', '<title>Album · Lommeudgave · fri udgave</title>')
        s = s.replace('<p class="undertitel">Album · Lommeudgave</p>', '<p class="undertitel">Album · Lommeudgave · fri udgave</p>')
    (ROD / ud_fil).write_text(s, encoding='utf-8')
    print(f'Lavet: {ud_fil}')


if __name__ == '__main__':
    skabelon = (ROD / 'album-lomme-bygger.html').read_text(encoding='utf-8')
    lav(skabelon, 'album-bygger.html', 'album-lomme-bygger.html')
    if (ROD / 'fri' / 'album-bygger.html').exists():
        lav(skabelon, 'fri/album-bygger.html', 'fri/album-lomme-bygger.html', fri=True)
