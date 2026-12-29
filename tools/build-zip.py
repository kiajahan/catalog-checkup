"""Build the installable zip with only the files WordPress needs.

Run:  python tools/build-zip.py           ->  ../catalog-checkup-<version>.zip        (GitHub, with translations)
      python tools/build-zip.py --wporg   ->  ../catalog-checkup-<version>-wporg.zip  (wordpress.org)

The wordpress.org edition has no languages folder and no code that loads it:
wordpress.org makes and delivers translations itself.
"""
import os
import re
import sys
import zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WPORG = '--wporg' in sys.argv[1:]
SHIP = ['catalog-checkup.php', 'uninstall.php', 'readme.txt', 'LICENSE', 'assets', 'includes'] + ([] if WPORG else ['languages'])


def cut(text, pattern):
    """Remove exactly one match, or stop: a build must never quietly keep the wrong text."""
    text, n = re.subn(pattern, '', text, flags=re.S)
    if n != 1:
        sys.exit('Expected one match for %s, found %d' % (pattern, n))
    return text


def content(rel):
    data = open(os.path.join(ROOT, rel), 'rb').read()
    if WPORG and rel == 'catalog-checkup.php':
        text = cut(data.decode('utf-8'), r'\r?\n// GitHub edition: start\..*?// GitHub edition: end\.\r?\n')
        data = cut(text, r' \* Domain Path:[^\n]*\n').encode('utf-8')
    if WPORG and rel == 'readme.txt':
        data = cut(data.decode('utf-8'), r'\*\*Persian \(fa_IR\) and Turkish \(tr_TR\) translations included\*\*[^\n]*\n\r?\n').encode('utf-8')
    return data


main = open(os.path.join(ROOT, 'catalog-checkup.php'), encoding='utf-8').read()
version = re.search(r"define\( 'CATALOGCHECKUP_VERSION', '([^']+)' \)", main).group(1)
out = os.path.join(os.path.dirname(ROOT), 'catalog-checkup-%s%s.zip' % (version, '-wporg' if WPORG else ''))
n = 0
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    for item in SHIP:
        path = os.path.join(ROOT, item)
        files = [path] if os.path.isfile(path) else [os.path.join(d, f) for d, _, fs in os.walk(path) for f in sorted(fs)]
        for f in sorted(files):
            rel = os.path.relpath(f, ROOT).replace(os.sep, '/')
            z.writestr('catalog-checkup/' + rel, content(rel))
            n += 1
print(out, n, 'files')
